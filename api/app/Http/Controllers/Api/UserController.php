<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        // Fetch all users and eager-load their linked access role.
        // We only select the specific columns we need from the accesses table to keep the payload light.
        $users = User::with('access:access_id,access_name')
            ->orderBy('name', 'asc')
            ->get();

        return response()->json($users);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'access_id' => 'required|exists:accesses,access_id',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        
        // Auto-verify user on creation (optional based on your flow)
        $validated['email_verified_at'] = now(); 

        $user = User::create($validated);
        return response()->json($user, 201);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->user_id, 'user_id')],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->user_id, 'user_id')],
            'access_id' => 'required|exists:accesses,access_id',
        ]);

        $user->update($validated);
        return response()->json($user);
    }

    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        
        // Sets a default password. In production, consider sending an email link instead.
        $user->update([
            'password' => Hash::make('password123') 
        ]);

        return response()->json(['message' => 'Password reset successfully']);
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        // If it has a date, set to null (Deactivate). If null, set to now (Activate).
        $user->email_verified_at = $user->email_verified_at ? null : now();
        $user->save();

        return response()->json(['email_verified_at' => $user->email_verified_at]);
    }
}


