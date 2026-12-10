<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request){
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check(
            $credentials['password'], $user->password
        )){
            return response()->json(['message' => 'Identifiants incorrects'] , 401);
        }
        $token = $user->createToken('mobile-app');
        
        return response()->json([
            'user' => $user,
            'token' => $token->plainTextToken
        ]);
    }

    // Inscription
    public function register(Request $request){
        $data = $request->validate([
            'name'=> 'required|string|max:225',
            'email'=> 'required|email|unique:users',
            'password'=> 'required|string|min:8',
        ]);
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => hash::make($data['password']) ,
        ]);
        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ], 201);
    }
    public function logout(Request $request){
        $request->user()
        ->tokens()
        ->delete();
        
        return response()->json([
            'message' => 'Deconnexion reussie'
        ]);
    }
}
