<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Produit;
use App\Models\Commande;
use Illuminate\Http\Request;

class ClientDashboardController extends Controller
{
    /**
     * Afficher le dashboard client
     */
    public function index()
    {
        $client = auth()->guard('client')->user();
        
        // Statistiques du client
        $totalCommandes = Commande::where('customer_id', $client->id_client)->count();
        $totalDepense = Commande::where('customer_id', $client->id_client)
            ->where('statut', '!=', 'cancelled')
            ->sum('grand_total');
        
        // Dernières commandes
        $dernieresCommandes = Commande::where('customer_id', $client->id_client)
            ->with(['lignesCommande.produit'])
            ->orderBy('placed_at', 'desc')
            ->limit(5)
            ->get();
        
        // Produits populaires
        $produitsPopulaires = Produit::with('category')
            ->where('stock', '>', 0)
            ->orderBy('stock', 'desc')
            ->limit(8)
            ->get();
        
        // Catégories
        $categories = Category::with('produits')->get();
        
        return view('client.dashboard', compact(
            'client',
            'totalCommandes',
            'totalDepense',
            'dernieresCommandes',
            'produitsPopulaires',
            'categories'
        ));
    }
}
