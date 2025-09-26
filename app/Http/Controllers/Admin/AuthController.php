<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Debug: Vérifier si l'utilisateur existe
        $user = \App\Models\User::where('email', $credentials['email'])->first();
        
        if (!$user) {
            return back()->withErrors([
                'email' => 'Aucun utilisateur trouvé avec cet email.',
            ]);
        }

        // Debug: Vérifier le mot de passe
        if (!\Illuminate\Support\Facades\Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'email' => 'Mot de passe incorrect.',
            ]);
        }

        // Authentifier l'utilisateur
        if (Auth::loginUsingId($user->id)) {
            $request->session()->regenerate();
            
            // Vérifier si c'est un admin
            if (Auth::user()->email === 'admin@admin.com') {
                return redirect()->intended(route('admin.dashboard'));
            } else {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Accès non autorisé. Cette zone est réservée aux administrateurs.',
                ]);
            }
        }

        return back()->withErrors([
            'email' => 'Erreur lors de la connexion.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')->with('success', 'Déconnexion admin réussie !');
    }
}