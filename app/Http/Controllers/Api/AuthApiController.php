<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthApiController extends Controller
{
    // Register / SignUp
    public function signup(Request $request)
    {
        $validateuser = Validator::make(
            $request->all(),
            [
                'name'     => 'required|string|max:225',
                'email'    => 'required|email|unique:users,email',
                'password' => 'required|min:6',
            ]
        );

        if ($validateuser->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation Error',
                'errors'  => $validateuser->errors()->all()
            ], 401);
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'User created successfully',
            'user'    => $user,
        ], 200);
    }

    // Login
    public function login(Request $request)
    {
        $validateuser = Validator::make(
            $request->all(),
            [
                'email'    => 'required|email',
                'password' => 'required',
            ]
        );

        if ($validateuser->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation Error',
                'errors'  => $validateuser->errors()->all()
            ], 401);
        }

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $authUser = Auth::user();

            return response()->json([
                'status'     => true,
                'message'    => 'User logged in successfully',
                'token'      => $authUser->createToken("API Token")->plainTextToken,
                'token_type' => 'bearer',
            ], 200);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Email & password do not match',
            ], 401);
        }
    }

    // Logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Logged out successfully',
        ], 200);
    }
}
