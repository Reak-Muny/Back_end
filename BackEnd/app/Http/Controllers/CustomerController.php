<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    // 🔹 Signup
    public function C_signup(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:4'
        ]);

        // Check if email exists
        $existing = DB::table('customer_users')->where('email', $request->email)->first();
        if ($existing) {
            return response()->json(['message' => 'Email already registered'], 409);
        }

        // Insert new user
        // Insert new user and get ID
        $userId = DB::table('customer_users')->insertGetId([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        // Fetch user data (without password)
        $user = DB::table('customer_users')
            ->select('id', 'name', 'email')
            ->where('id', $userId)
            ->first();

        return response()->json([
            'status' => true,
            'message' => 'Signup successful',
            'user' => $user
        ]);
    }

    // 🔹 Signin
    public function C_signin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = DB::table('customer_users')->where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'Email not found'], 404);
        }

        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid password'], 401);
        }

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'user' => $user
        ], 200);
    }
}
