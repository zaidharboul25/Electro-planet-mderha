<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Afficher le catalogue des produits
     */
    public function index(Request $request)
    {
        $query = Produit::with('category');
        
        // Recherche par nom
        if ($request->filled('search')) {
            $query->where('nom', 'like', '%' . $request->search . '%');
        }
        
        // Filtrage par catégorie
        if ($request->filled('category')) {
            $query->where('categorie', $request->category);
        }
        
        // Tri
        $sort = $request->get('sort', 'nom');
        $direction = $request->get('direction', 'asc');
        
        if (in_array($sort, ['nom', 'prix'])) {
            $query->orderBy($sort, $direction);
        }
        
        $produits = $query->paginate(12);
        $categories = Category::all();
        
        return view('client.products.index', compact('produits', 'categories'));
    }
    
    /**
     * Afficher les détails d'un produit
     */
    public function show($id)
    {
        $produit = Produit::with('category')->findOrFail($id);
        
        // Produits similaires (même catégorie)
        $produitsSimilaires = Produit::where('categorie', $produit->categorie)
            ->where('id_produit', '!=', $id)
            ->limit(4)
            ->get();
            
        return view('client.products.show', compact('produit', 'produitsSimilaires'));
    }
}
