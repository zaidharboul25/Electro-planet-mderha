<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Commande;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        try {
            $clients = Client::withCount('commandes')->paginate(15);
        } catch (\Exception $e) {
            $clients = new \Illuminate\Pagination\LengthAwarePaginator(
                collect(),
                0,
                15,
                1,
                ['path' => request()->url(), 'pageName' => 'page']
            );
        }
        return view('admin.clients.index', compact('clients'));
    }

    public function show(Client $client)
    {
        $client->load('commandes.lignesCommande.produit');
        $orders = $client->commandes()->orderBy('placed_at', 'desc')->paginate(10);
        
        return view('admin.clients.show', compact('client', 'orders'));
    }

    public function toggleStatus(Client $client)
    {
        // Pour l'instant, on ne peut que désactiver/réactiver via un champ virtuel
        // Comme il n'y a pas de champ status dans la table, on peut ajouter une logique
        // Par exemple, on pourrait utiliser un champ 'active' ou 'is_active'
        
        return redirect()->route('admin.clients.index')
            ->with('info', 'Fonctionnalité de désactivation des clients non implémentée dans la base de données.');
    }
}