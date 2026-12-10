<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request){
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)){
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
            return redirect()->intended('/products');
        }
        return back()->withErrors([
            'email' => 'Identifiants incorrects'
        ]);
    }

    public function logout(Request $request)
    {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    
    return redirect('/login');
    }

    public function showRegister()
{
    return view('auth.register'); // Wla 'register' ila l'fichier machi f dossier auth
}

public function register(Request $request)
{
    // 1. Validation des données
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
    ]);

    // 2. Création de l'utilisateur
    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
        'role' => 'client',
    ]);

    // 3. Connexion automatique
    Auth::login($user);

    return redirect()->route('products.index')->with('success', 'Compte créé avec succès !');
}
}
