<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\LigneCommande;
use App\Models\Payment;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Afficher l'historique des commandes du client
     */
    public function index()
    {
        $commandes = Commande::where('customer_id', Auth::guard('client')->id())
            ->with(['lignesCommande.produit', 'payments'])
            ->orderBy('placed_at', 'desc')
            ->paginate(10);
            
        return view('client.orders.index', compact('commandes'));
    }
    
    /**
     * Afficher les détails d'une commande
     */
    public function show($id)
    {
        $commande = Commande::where('customer_id', Auth::guard('client')->id())
            ->where('order_id', $id)
            ->with(['lignesCommande.produit', 'payments'])
            ->firstOrFail();
            
        return view('client.orders.show', compact('commande'));
    }
    
    /**
     * Créer une nouvelle commande depuis le panier
     */
    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|max:255',
        ]);
        
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide!');
        }
        
        // Calculer le total
        $subtotal = 0;
        $items = [];
        
        foreach ($cart as $id => $details) {
            $produit = Produit::find($id);
            if ($produit && $produit->stock >= $details['quantite']) {
                $total = $produit->prix * $details['quantite'];
                $subtotal += $total;
                
                $items[] = [
                    'produit' => $produit,
                    'quantite' => $details['quantite'],
                    'prix_unitaire' => $produit->prix,
                    'total' => $total
                ];
            } else {
                return redirect()->route('cart.index')->with('error', 'Stock insuffisant pour le produit: ' . $produit->nom);
            }
        }
        
        // Calculer les taxes et frais de port
        $tax = $subtotal * 0.1; // 10% de TVA
        $shipping = $subtotal > 100 ? 0 : 10; // Frais de port gratuits au-dessus de 100€
        $grandTotal = $subtotal + $tax + $shipping;
        
        // Créer la commande
        $commande = new Commande();
        $commande->order_number = 'CMD-' . strtoupper(Str::random(8));
        $commande->customer_id = Auth::guard('client')->id();
        $commande->statut = 'pending';
        $commande->subtotal = $subtotal;
        $commande->tax = $tax;
        $commande->shipping_cost = $shipping;
        $commande->grand_total = $grandTotal;
        $commande->save();
        
        // Créer les lignes de commande
        foreach ($items as $item) {
            $ligneCommande = new LigneCommande();
            $ligneCommande->order_id = $commande->order_id;
            $ligneCommande->id_produit = $item['produit']->id_produit;
            $ligneCommande->quantite = $item['quantite'];
            $ligneCommande->prix_unitaire = $item['prix_unitaire'];
            $ligneCommande->save();
            
            // Mettre à jour le stock
            $item['produit']->stock -= $item['quantite'];
            $item['produit']->save();
        }
        
        // Vider le panier
        session()->forget('cart');
        
        return redirect()->route('payment.create', $commande->order_id)
            ->with('success', 'Commande créée avec succès!');
    }
}
