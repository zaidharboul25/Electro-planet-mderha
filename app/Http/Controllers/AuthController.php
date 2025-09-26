<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }
    
    public function showRegister()
    {
        return view('auth.register');
    }
    
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);
        
        // Essayer d'abord avec la table users (pour les admins)
        $user = User::where('email', $request->email)->first();
        
        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            
            // Si c'est un admin, rediriger vers le panneau admin
            if ($user->email === 'admin@admin.com') {
                return redirect()->route('admin.dashboard')->with('success', 'Connexion admin réussie !');
            }
            
            return redirect()->route('dashboard')->with('success', 'Connexion réussie !');
        }
        
        // Essayer avec la table client (pour les clients normaux)
        $client = Client::where('email', $request->email)->first();
        
        if ($client && Hash::check($request->password, $client->mot_de_passe)) {
            Auth::guard('client')->login($client);
            return redirect()->route('client.dashboard')->with('success', 'Connexion réussie !');
        }
        
        throw ValidationException::withMessages([
            'email' => 'Les identifiants fournis sont incorrects.'
        ]);
    }
    
    public function register(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|unique:Client,email',
            'telephone' => 'nullable|string|max:30',
            'adresse' => 'nullable|string|max:255',
            'password' => 'required|min:6|confirmed'
        ]);
        
        $client = Client::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
            'mot_de_passe' => Hash::make($request->password)
        ]);
        
        Auth::guard('client')->login($client);
        
        return redirect()->route('client.dashboard')->with('success', 'Inscription réussie ! Bienvenue !');
    }
    
    public function logout()
    {
        Auth::guard('client')->logout();
        return redirect()->route('home')->with('success', 'Déconnexion réussie !');
    }
}
