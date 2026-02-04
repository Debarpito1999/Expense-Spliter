<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GroupController extends Controller
{
    /**
     * API: Get all users (excluding current user) for group creation.
     * Route must be protected by auth:sanctum and called with Authorization: Bearer <TOKEN>.
     */
    public function getUsers(Request $request)
    {
        $currentUser = $request->user();
        
        $users = User::where('id', '!=', $currentUser->id)
                    ->select('id', 'name', 'email')
                    ->orderBy('name')
                    ->get();

        return response()->json([
            'users' => $users,
        ]);
    }

    /**
     * API: Create a new group with selected members.
     * Route must be protected by auth:sanctum and called with Authorization: Bearer <TOKEN>.
     */
    public function create(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'member_ids' => 'required|array|min:1',
            'member_ids.*' => 'exists:users,id',
        ]);

        $currentUser = $request->user();

        // Ensure current user is not in member_ids (they're automatically added as creator)
        $memberIds = array_filter($validated['member_ids'], function($id) use ($currentUser) {
            return $id != $currentUser->id;
        });

        DB::beginTransaction();
        try {
            // Create the group
            $group = Group::create([
                'name' => $validated['name'],
                'created_by' => $currentUser->id,
            ]);

            // Add creator as a member
            $group->members()->attach($currentUser->id);

            // Add selected members
            if (!empty($memberIds)) {
                $group->members()->attach($memberIds);
            }

            DB::commit();

            // Load relationships for response
            $group->load(['creator', 'members']);

            return response()->json([
                'message' => 'Group created successfully',
                'group' => $group,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create group',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: Get all groups for the authenticated user.
     * Route must be protected by auth:sanctum and called with Authorization: Bearer <TOKEN>.
     */
    public function index(Request $request)
    {
        $currentUser = $request->user();

        // Get groups where user is creator or member
        $groups = Group::where(function($query) use ($currentUser) {
                        $query->where('created_by', $currentUser->id)
                              ->orWhereHas('members', function($q) use ($currentUser) {
                                  $q->where('users.id', $currentUser->id);
                              });
                    })
                    ->with(['creator', 'members'])
                    ->orderBy('created_at', 'desc')
                    ->get();

        return response()->json([
            'groups' => $groups,
        ]);
    }

    /**
     * Web: Show a single group's detail page.
     * This page is rendered server-side and can show the group's basic information.
     */
    public function show(Group $group)
    {
        // Eager-load related data for display
        $group->load(['creator', 'members']);

        return view('groups.show', [
            'group' => $group,
        ]);
    }
}

