<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseSplit;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    /**
     * API: Create a new expense with splits.
     * Route must be protected by auth:sanctum and called with Authorization: Bearer <TOKEN>.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'group_id' => 'required|exists:groups,id',
            'amount' => 'required|numeric|min:0.01',
            'category' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'expense_date' => 'required|date',
            'splits' => 'required|array|min:1',
            'splits.*.user_id' => 'required|exists:users,id',
            'splits.*.share_amount' => 'required|numeric|min:0.01',
        ]);

        $currentUser = $request->user();
        $group = Group::findOrFail($validated['group_id']);

        // Verify user is a member of the group
        if (!$group->members->contains($currentUser->id) && $group->created_by !== $currentUser->id) {
            return response()->json([
                'message' => 'You are not a member of this group.',
            ], 403);
        }

        // Verify all split users are members of the group
        $groupMemberIds = $group->members->pluck('id')->toArray();
        $groupMemberIds[] = $group->created_by; // Include creator
        
        foreach ($validated['splits'] as $split) {
            if (!in_array($split['user_id'], $groupMemberIds)) {
                return response()->json([
                    'message' => 'All split users must be members of the group.',
                ], 422);
            }
        }

        // Verify split amounts sum equals total amount (with small tolerance for floating point)
        $totalSplitAmount = array_sum(array_column($validated['splits'], 'share_amount'));
        if (abs($totalSplitAmount - $validated['amount']) > 0.01) {
            return response()->json([
                'message' => 'The sum of split amounts must equal the total expense amount.',
            ], 422);
        }

        DB::beginTransaction();
        try {
            // Create the expense
            $expense = Expense::create([
                'group_id' => $validated['group_id'],
                'paid_by' => $currentUser->id,
                'amount' => $validated['amount'],
                'category' => $validated['category'] ?? null,
                'description' => $validated['description'] ?? null,
                'expense_date' => $validated['expense_date'],
            ]);

            // Create expense splits
            foreach ($validated['splits'] as $split) {
                ExpenseSplit::create([
                    'expense_id' => $expense->id,
                    'user_id' => $split['user_id'],
                    'share_amount' => $split['share_amount'],
                ]);
            }

            DB::commit();

            // Load relationships for response
            $expense->load(['group', 'payer', 'splits.user']);

            return response()->json([
                'message' => 'Expense created successfully',
                'expense' => $expense,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create expense',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: Get all expenses where the authenticated user owes money (has splits).
     * Route must be protected by auth:sanctum and called with Authorization: Bearer <TOKEN>.
     */
    public function getUserExpenses(Request $request)
    {
        $currentUser = $request->user();

        // Get all expense splits for the current user (both paid and unpaid)
        $splits = ExpenseSplit::where('user_id', $currentUser->id)
            ->with(['expense.group', 'expense.payer', 'paidToUser'])
            ->orderBy('is_paid', 'asc') // Unpaid first
            ->orderBy('expense_id', 'desc')
            ->get();

        // Format the data to show what the user owes
        $expenses = $splits->map(function ($split) {
            return [
                'split_id' => $split->id,
                'id' => $split->expense_id,
                'expense' => [
                    'id' => $split->expense->id,
                    'amount' => $split->expense->amount,
                    'category' => $split->expense->category,
                    'description' => $split->expense->description,
                    'expense_date' => $split->expense->expense_date,
                    'paid_by' => [
                        'id' => $split->expense->payer->id,
                        'name' => $split->expense->payer->name,
                    ],
                ],
                'group' => [
                    'id' => $split->expense->group->id,
                    'name' => $split->expense->group->name,
                ],
                'share_amount' => $split->share_amount,
                'is_paid' => $split->is_paid,
                'payment_method' => $split->payment_method,
                'paid_at' => $split->paid_at,
                'paid_to' => $split->paid_to ? [
                    'id' => $split->paidToUser->id ?? $split->paid_to,
                    'name' => $split->paidToUser->name ?? 'Unknown',
                ] : null,
            ];
        });

        return response()->json([
            'expenses' => $expenses,
        ]);
    }

    /**
     * API: Mark an expense split as paid.
     * Route must be protected by auth:sanctum and called with Authorization: Bearer <TOKEN>.
     */
    public function markAsPaid(Request $request, $splitId)
    {
        $validated = $request->validate([
            'payment_method' => 'required|string|in:Cash,UPI,Bank Transfer',
        ]);

        $currentUser = $request->user();

        // Find the expense split with expense relationship
        $split = ExpenseSplit::with('expense')->findOrFail($splitId);

        // Verify the split belongs to the current user
        if ($split->user_id !== $currentUser->id) {
            return response()->json([
                'message' => 'You can only mark your own expense splits as paid.',
            ], 403);
        }

        // Check if already paid
        if ($split->is_paid) {
            return response()->json([
                'message' => 'This expense split has already been marked as paid.',
            ], 422);
        }

        // Get the original payer (who split/paid the expense)
        $originalPayerId = $split->expense->paid_by;

        // Mark as paid - set paid_to to the original payer
        $split->update([
            'is_paid' => true,
            'payment_method' => $validated['payment_method'],
            'paid_at' => now(),
            'paid_to' => $originalPayerId,
        ]);

        // Reload relationships
        $split->load(['expense.group', 'expense.payer']);

        return response()->json([
            'message' => 'Expense split marked as paid successfully',
            'split' => [
                'id' => $split->id,
                'is_paid' => $split->is_paid,
                'payment_method' => $split->payment_method,
                'paid_at' => $split->paid_at,
            ],
        ]);
    }

    /**
     * API: Get all payments received by the authenticated user (where paid_to = current user).
     * Route must be protected by auth:sanctum and called with Authorization: Bearer <TOKEN>.
     */
    public function getReceivedPayments(Request $request)
    {
        $currentUser = $request->user();

        // Get all expense splits where the current user is the recipient (paid_to)
        $splits = ExpenseSplit::where('paid_to', $currentUser->id)
            ->where('is_paid', true)
            ->with(['expense.group', 'expense.payer', 'user'])
            ->orderBy('paid_at', 'desc')
            ->get();

        // Format the data to show payments received
        $payments = $splits->map(function ($split) {
            return [
                'split_id' => $split->id,
                'expense_id' => $split->expense_id,
                'expense' => [
                    'id' => $split->expense->id,
                    'amount' => $split->expense->amount,
                    'category' => $split->expense->category,
                    'description' => $split->expense->description,
                    'expense_date' => $split->expense->expense_date,
                ],
                'group' => [
                    'id' => $split->expense->group->id,
                    'name' => $split->expense->group->name,
                ],
                'paid_by_user' => [
                    'id' => $split->user->id,
                    'name' => $split->user->name,
                    'email' => $split->user->email,
                ],
                'share_amount' => $split->share_amount,
                'payment_method' => $split->payment_method,
                'paid_at' => $split->paid_at,
            ];
        });

        return response()->json([
            'payments' => $payments,
        ]); 
    }
}

 
