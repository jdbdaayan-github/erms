<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Access;
use Illuminate\Http\Request;

class AccessController extends Controller
{
    public function index()
    {
        $accesses = Access::with('creator:user_id,name') 
            ->withCount('users') // <-- This magically adds a `users_count` property to the JSON
            ->where('deleted', false)
            ->orderBy('access_name', 'asc')
            ->get();

        return response()->json($accesses);
    }
}
