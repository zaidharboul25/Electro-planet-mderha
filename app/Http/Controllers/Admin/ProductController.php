<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        try {
            $products = Produit::with('category')->paginate(15);
        } catch (\Exception $e) {
            $products = new \Illuminate\Pagination\LengthAwarePaginator(
                collect(),
                0,
                15,
                1,
                ['path' => request()->url(), 'pageName' => 'page']
            );
        }
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        try {
            $categories = Category::all();
        } catch (\Exception $e) {
            $categories = collect();
        }
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:150',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categorie' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $data = $request->all();
            
            // Gérer l'upload de l'image
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                
                // Debug: vérifier que le fichier est valide
                if ($image->isValid()) {
                    // Utiliser move() au lieu de storeAs()
                    $destinationPath = storage_path('app/public/products');
                    $image->move($destinationPath, $imageName);
                    $data['image'] = 'products/' . $imageName;
                    
                    // Debug: vérifier que le fichier a été créé
                    $fullPath = $destinationPath . '/' . $imageName;
                    if (file_exists($fullPath)) {
                        \Log::info("Image uploadée avec succès: " . $fullPath);
                    } else {
                        \Log::error("Échec de l'upload de l'image: " . $fullPath);
                    }
                } else {
                    \Log::error("Fichier image invalide: " . $image->getErrorMessage());
                }
            }
            
            Produit::create($data);
            return redirect()->route('admin.products.index')
                ->with('success', 'Produit créé avec succès.');
        } catch (\Exception $e) {
            \Log::error("Erreur lors de la création du produit: " . $e->getMessage());
            return redirect()->route('admin.products.index')
                ->with('error', 'Erreur lors de la création du produit: ' . $e->getMessage());
        }
    }

    public function show(Produit $product)
    {
        $product->load('category');
        return view('admin.products.show', compact('product'));
    }

    public function edit(Produit $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Produit $product)
    {
        $request->validate([
            'nom' => 'required|string|max:150',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categorie' => 'nullable|exists:category,category_id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        
        // Gérer l'upload de la nouvelle image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($product->image && file_exists(storage_path('app/public/' . $product->image))) {
                unlink(storage_path('app/public/' . $product->image));
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $destinationPath = storage_path('app/public/products');
            $image->move($destinationPath, $imageName);
            $data['image'] = 'products/' . $imageName;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit mis à jour avec succès.');
    }

    public function destroy(Produit $product)
    {
        // Supprimer l'image associée si elle existe
        if ($product->image && file_exists(storage_path('app/public/' . $product->image))) {
            unlink(storage_path('app/public/' . $product->image));
        }
        
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit supprimé avec succès.');
    }
}