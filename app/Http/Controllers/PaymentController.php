<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;
use App\Models\Payment;
use App\Models\ExpenseSplit;

class PaymentController extends Controller
{
    /**
     * Show payment gateway page
     */
    public function showPaymentGateway(Request $request, ExpenseSplit $expenseSplit)
    {
        $expenseSplit->load(['expense.group', 'expense.payer', 'user']);
        
        // Verify the user owns this split (if authenticated via token)
        if (auth()->check() && $expenseSplit->user_id !== auth()->id()) {
            abort(403, 'Unauthorized. This expense split does not belong to you.');
        }
        
        // Check if already paid
        if ($expenseSplit->is_paid) {
            return redirect()->route('dashboard')->with('error', 'This expense has already been paid.');
        }
        
        return view('payments.gateway', [
            'expenseSplit' => $expenseSplit,
            'razorpayKey' => config('services.razorpay.key'),
        ]);
    }

    /**
     * Create Razorpay order for payment
     */
    public function createOrder(Request $request)
    {
        try {
            // Check authentication
            $userId = auth()->id();
            if (!$userId) {
                Log::error('Payment Order Creation: User not authenticated');
                return response()->json([
                    'message' => 'Authentication required. Please login again.'
                ], 401);
            }

            $request->validate([
                'expense_split_id' => 'required|exists:expense_splits,id',
                'amount' => 'required|numeric|min:0.01',
            ]);

            $expenseSplit = ExpenseSplit::findOrFail($request->expense_split_id);
            
            // Verify the user owns this split
            if ($expenseSplit->user_id !== $userId) {
                return response()->json([
                    'message' => 'Unauthorized. This expense split does not belong to you.'
                ], 403);
            }

            // Check if already paid
            if ($expenseSplit->is_paid) {
                return response()->json([
                    'message' => 'This expense split has already been paid.'
                ], 400);
            }

            // Check Razorpay credentials
            $razorpayKey = config('services.razorpay.key');
            $razorpaySecret = config('services.razorpay.secret');
            
            if (!$razorpayKey || !$razorpaySecret) {
                Log::error('Payment Order Creation: Razorpay credentials not configured');
                return response()->json([
                    'message' => 'Payment gateway not configured. Please contact administrator.'
                ], 500);
            }

            // Initialize Razorpay API
            $api = new Api($razorpayKey, $razorpaySecret);

            // Create Razorpay order
            $order = $api->order->create([
                'receipt' => 'EXP_SPLIT_' . $expenseSplit->id . '_' . uniqid(),
                'amount' => (int)($request->amount * 100), // Convert to paise
                'currency' => 'INR',
                'notes' => [
                    'expense_split_id' => $expenseSplit->id,
                    'user_id' => auth()->id(),
                ]
            ]);

            // Create payment record
            $payment = Payment::create([
                'expense_split_id' => $expenseSplit->id,
                'user_id' => auth()->id(),
                'amount' => $request->amount,
                'currency' => 'INR',
                'payment_method' => 'razorpay',
                'status' => 'pending',
                'razorpay_order_id' => $order['id'],
                'razorpay_response' => $order->toArray(),
            ]);

            return response()->json([
                'success' => true,
                'order_id' => $order['id'],
                'razorpay_key' => config('services.razorpay.key'),
                'amount' => $request->amount,
                'currency' => 'INR',
                'payment_id' => $payment->id,
            ]);
        } catch (\Razorpay\Api\Errors\Error $e) {
            Log::error('Razorpay API Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
                'expense_split_id' => $request->expense_split_id ?? null,
            ]);
            return response()->json([
                'message' => 'Failed to create payment order: ' . $e->getMessage(),
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        } catch (\Exception $e) {
            Log::error('Payment Order Creation Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
                'expense_split_id' => $request->expense_split_id ?? null,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return response()->json([
                'message' => 'An error occurred while creating the payment order.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Verify Razorpay payment and update records
     */
    public function verifyPayment(Request $request)
    {
        try {
            $request->validate([
                'razorpay_payment_id' => 'required|string',
                'razorpay_order_id' => 'required|string',
                'razorpay_signature' => 'required|string',
                'payment_id' => 'required|exists:payments,id',
            ]);

            $payment = Payment::findOrFail($request->payment_id);
            
            // Verify the payment belongs to the authenticated user
            if ($payment->user_id !== auth()->id()) {
                return response()->json([
                    'message' => 'Unauthorized. This payment does not belong to you.'
                ], 403);
            }

            // Verify signature
            $generatedSignature = hash_hmac(
                'sha256',
                $request->razorpay_order_id . "|" . $request->razorpay_payment_id,
                config('services.razorpay.secret')
            );

            if ($generatedSignature !== $request->razorpay_signature) {
                $payment->markAsFailed('Invalid signature');
                return response()->json([
                    'message' => 'Payment verification failed: Invalid signature'
                ], 400);
            }

            // Initialize Razorpay API to verify payment
            $api = new Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            // Fetch payment details from Razorpay
            $razorpayPayment = $api->payment->fetch($request->razorpay_payment_id);

            // Update payment record
            $payment->update([
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
                'razorpay_response' => $razorpayPayment->toArray(),
                'status' => $razorpayPayment['status'] === 'captured' ? 'captured' : 'authorized',
                'paid_at' => now(),
            ]);

            // If payment is captured, update expense split
            if ($razorpayPayment['status'] === 'captured') {
                $expenseSplit = $payment->expenseSplit;
                $expenseSplit->update([
                    'is_paid' => true,
                    'payment_method' => 'razorpay',
                    'paid_at' => now(),
                    'paid_to' => $expenseSplit->expense->paid_by, // The original payer
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Payment successful and verified',
                    'payment' => $payment->fresh(),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment authorized. Waiting for capture.',
                'payment' => $payment->fresh(),
            ]);
        } catch (\Razorpay\Api\Errors\Error $e) {
            Log::error('Razorpay Verification Error: ' . $e->getMessage());
            
            if (isset($payment)) {
                $payment->markAsFailed($e->getMessage());
            }
            
            return response()->json([
                'message' => 'Payment verification failed: ' . $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            Log::error('Payment Verification Error: ' . $e->getMessage());
            
            if (isset($payment)) {
                $payment->markAsFailed($e->getMessage());
            }
            
            return response()->json([
                'message' => 'An error occurred while verifying the payment.'
            ], 500);
        }
    }

    /**
     * Get payment status
     */
    public function getPaymentStatus(Request $request, $paymentId)
    {
        try {
            $payment = Payment::where('id', $paymentId)
                ->where('user_id', auth()->id())
                ->with(['expenseSplit.expense', 'user'])
                ->firstOrFail();

            return response()->json([
                'success' => true,
                'payment' => $payment,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Payment not found.'
            ], 404);
        }
    }
}
