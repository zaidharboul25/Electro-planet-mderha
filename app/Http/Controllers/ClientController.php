<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    /**
     * Afficher le profil du client
     */
    public function profile()
    {
        $client = Auth::guard('client')->user();
        return view('client.profile.show', compact('client'));
    }
    
    /**
     * Afficher le formulaire d'édition du profil
     */
    public function edit()
    {
        $client = Auth::guard('client')->user();
        return view('client.profile.edit', compact('client'));
    }
    
    /**
     * Mettre à jour le profil du client
     */
    public function update(Request $request)
    {
        $client = Auth::guard('client')->user();
        
        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:client,email,' . $client->id_client . ',id_client',
            'telephone' => 'nullable|string|max:30',
            'adresse' => 'nullable|string|max:255',
            'current_password' => 'required_with:new_password|current_password:client',
            'new_password' => 'nullable|string|min:8|confirmed',
        ]);
        
        $client->nom = $request->nom;
        $client->prenom = $request->prenom;
        $client->email = $request->email;
        $client->telephone = $request->telephone;
        $client->adresse = $request->adresse;
        
        if ($request->filled('new_password')) {
            $client->mot_de_passe = Hash::make($request->new_password);
        }
        
        $client->save();
        
        return redirect()->route('client.profile')->with('success', 'Profil mis à jour avec succès!');
    }
}
