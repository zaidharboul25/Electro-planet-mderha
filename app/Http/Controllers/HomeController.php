<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        // Produits populaires pour la page d'accueil
        $produits = Produit::with('category')
            ->where('stock', '>', 0)
            ->orderBy('stock', 'desc')
            ->take(8)
            ->get();
            
        // Catégories principales
        $categories = Category::with('produits')
            ->whereNull('parent_id')
            ->take(6)
            ->get();
        
        return view('home', compact('produits', 'categories'));
    }
    
    public function dashboard()
    {
        $client = Auth::user();
        return view('dashboard', compact('client'));
    }
}
