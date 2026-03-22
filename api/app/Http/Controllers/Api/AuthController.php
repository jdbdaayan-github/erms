<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        // Check user - ginagamit natin ang 'username' base sa common setups
        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Invalid login credentials.'
            ], 401);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (is_null($user->email_verified_at)) {
            // Optional: Kung gumagamit ka rin ng web guard, i-logout para i-clear ang session
            Auth::logout(); 

            return response()->json([
                'message' => 'Your account is currently Pending. Please wait for an administrator to activate your access.'
            ], 403); // 403 Forbidden
        }

        $user->last_login = now();
        $user->save();

        $user->load('access:access_id,access_name');
        
        // Create Token (Sanctum)
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->user_id,
                'name' => $user->name,
                'username' => $user->username
            ]
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email', // Validation para sa email
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'message' => 'User registered successfully',
            'user'    => $user
        ], 201);
    }

    public function logout(Request $request)
    {
        // Delete the current access token being used by the request
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Successfully logged out.'
        ]);
    }
}
