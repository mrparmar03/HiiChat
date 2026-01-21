<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{



    public function loginView()
    {
        return view('auth.login');
    }
    public function registerView()
    {
        return view('auth.register');
    }

    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'username' => 'required|unique:users',
        ]);

        $user = User::create(
            [
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'username' => $request->username,
                'is_online' => false,
            ]
        );

        $token = $user->createToken("token")->plainTextToken;

        return response()->json(['message' => 'User created successfully', 'user' => $user, 'token' => $token], 201);
    }


    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();

            $token = $user->createToken("token")->plainTextToken;

            return response()->json(['message' => 'Login successful', 'user' => $user, 'token' => $token], 200);
        }

        return response()->json(['message' => 'Login failed'], 401);
    }
}
