<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        try {
            $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],

        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json(['user' => $user, 'token' => $token], 201);
        } catch (\Throwable $th) {
          return $th;
        }
    }

    public function login(Request $request)
    {try {
        
        $credentials = $request->validate([
            'email' => 'required|email',
            
        ]);
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        Auth::login($user);
        return response()->json([$user],200);
        
    } catch (\Throwable $th) {
        return $th;
    }
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    }
}
