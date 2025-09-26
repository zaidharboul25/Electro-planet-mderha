<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Afficher le panier
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $produits = [];
        $total = 0;
        
        foreach ($cart as $id => $details) {
            $produit = Produit::find($id);
            if ($produit) {
                $produits[] = [
                    'produit' => $produit,
                    'quantite' => $details['quantite'],
                    'total' => $produit->prix * $details['quantite']
                ];
                $total += $produit->prix * $details['quantite'];
            }
        }
        
        return view('client.cart.index', compact('produits', 'total'));
    }
    
    /**
     * Ajouter un produit au panier
     */
    public function add(Request $request, $id)
    {
        $produit = Produit::findOrFail($id);
        $quantite = $request->input('quantite', 1);
        
        $cart = session()->get('cart', []);
        
        if (isset($cart[$id])) {
            $cart[$id]['quantite'] += $quantite;
        } else {
            $cart[$id] = [
                'quantite' => $quantite,
                'prix' => $produit->prix
            ];
        }
        
        session()->put('cart', $cart);
        
        return redirect()->back()->with('success', 'Produit ajouté au panier avec succès!');
    }
    
    /**
     * Mettre à jour la quantité d'un produit dans le panier
     */
    public function update(Request $request, $id)
    {
        $quantite = $request->input('quantite');
        
        if ($quantite <= 0) {
            return $this->remove($id);
        }
        
        $cart = session()->get('cart', []);
        
        if (isset($cart[$id])) {
            $cart[$id]['quantite'] = $quantite;
            session()->put('cart', $cart);
        }
        
        return redirect()->back()->with('success', 'Panier mis à jour!');
    }
    
    /**
     * Supprimer un produit du panier
     */
    public function remove($id)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        
        return redirect()->back()->with('success', 'Produit supprimé du panier!');
    }
    
    /**
     * Vider le panier
     */
    public function clear()
    {
        session()->forget('cart');
        
        return redirect()->back()->with('success', 'Panier vidé!');
    }
    
    /**
     * Obtenir le nombre total d'articles dans le panier
     */
    public static function getCartCount()
    {
        $cart = session()->get('cart', []);
        $count = 0;
        
        foreach ($cart as $details) {
            $count += $details['quantite'];
        }
        
        return $count;
    }
}
