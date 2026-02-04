<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Optional: return Blade view for a simple HTML register page.
     * This page should call the POST /register endpoint via JavaScript (fetch / Axios)
     * and send the returned token in an Authorization header for subsequent API calls.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Optional: return Blade view for a simple HTML login page.
     * This page should call the POST /login endpoint via JavaScript.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * API: Register and return Sanctum token.
     * Client must store the plain-text token and send it as Authorization: Bearer <TOKEN>.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Create Sanctum token - hashed token is stored in personal_access_tokens table.
        $token = $user->createToken('auth_token', ['*'])->plainTextToken;

        return response()->json([
            'message' => 'User registered successfully',
            'token'   => $token,
            'user'    => $user,
        ], 201);
    }

    /**
     * API: Login and return Sanctum token.
     * Client must store the plain-text token and send it as Authorization: Bearer <TOKEN>.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials'],
            ]);
        }

        // Create Sanctum token - hashed token is stored in personal_access_tokens table.
        $token = $user->createToken('auth_token', ['*'])->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token'   => $token,
            'user'    => $user,
        ]);
    }

    /**
     * Show dashboard page (for web requests).
     * The page will use JavaScript to fetch user data via /api/user endpoint.
     */
    public function dashboard(Request $request)
    {
        // Always return the dashboard view (no auth required for page load)
        // The view will use JavaScript to fetch user data via API with Authorization header
        return view('dashboard');
    }

    /**
     * API: Return the authenticated user's data.
     * Route must be protected by auth:sanctum and called with Authorization: Bearer <TOKEN>.
     */
    public function getUser(Request $request)
    {
        return response()->json([
            'user' => $request->user(),
        ]);
    }

    /**
     * API: Logout by revoking the current access token.
     * Route must be protected by auth:sanctum and called with Authorization: Bearer <TOKEN>.
     */
    public function logout(Request $request)
    {
        if ($request->user()) {
            $request->user()->currentAccessToken()->delete();
        }

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }

    /**
     * API: Update the authenticated user's profile.
     * Route must be protected by auth:sanctum and called with Authorization: Bearer <TOKEN>.
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:100',
            'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
            'password' => 'sometimes|nullable|min:6|confirmed',
            'current_password' => 'required_with:password',
        ], [
            'current_password.required_with' => 'Current password is required to change your password.',
        ]);

        // If password is being changed, verify current password
        if (!empty($validated['password'])) {
            if (empty($validated['current_password']) || !Hash::check($validated['current_password'], $user->password)) {
                return response()->json([
                    'message' => 'The current password is incorrect.',
                    'errors' => [
                        'current_password' => ['The current password is incorrect.']
                    ]
                ], 422);
            }
        }

        // Update name if provided
        if (isset($validated['name'])) {
            $user->name = $validated['name'];
        }

        // Update email if provided
        if (isset($validated['email'])) {
            $user->email = $validated['email'];
        }

        // Update password if provided
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user->fresh(),
        ]);
    }

    /**
     * API: Delete the authenticated user's account.
     * Route must be protected by auth:sanctum and called with Authorization: Bearer <TOKEN>.
     * This will delete the user and all associated data (cascading deletes handled by database).
     */
    public function deleteAccount(Request $request)
    {
        $user = $request->user();

        // Delete all tokens for this user
        $user->tokens()->delete();

        // Delete the user (cascading deletes will handle groups and group_members)
        $user->delete();

        return response()->json([
            'message' => 'Account deleted successfully',
        ]);
    }
}