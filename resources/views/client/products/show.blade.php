@extends('layouts.client')

@section('title', $produit->nom)

@section('content')
<div class="container my-5">
    <!-- Fil d'Ariane -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Produits</a></li>
            @if($produit->category)
                <li class="breadcrumb-item">
                    <a href="{{ route('products.index', ['category' => $produit->category->category_id]) }}">
                        {{ $produit->category->name }}
                    </a>
                </li>
            @endif
            <li class="breadcrumb-item active">{{ $produit->nom }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Image du produit -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body p-0">
                    @if($produit->image)
                        <img src="{{ asset('storage/' . $produit->image) }}" 
                             alt="{{ $produit->nom }}" 
                             class="img-fluid w-100" 
                             style="max-height: 500px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 500px;">
                            <i class="fas fa-mobile-alt text-muted" style="font-size: 8rem;"></i>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Informations du produit -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h1 class="card-title display-6 fw-bold">{{ $produit->nom }}</h1>
                    
                    @if($produit->category)
                        <p class="text-muted">
                            <i class="fas fa-tags me-2"></i>
                            Catégorie: <span class="badge bg-primary">{{ $produit->category->name }}</span>
                        </p>
                    @endif

                    <div class="mb-4">
                        <span class="display-4 fw-bold text-primary">{{ number_format($produit->prix, 2) }} MAD</span>
                    </div>

                    <div class="mb-4">
                        <h5>Description</h5>
                        <p class="card-text">{{ $produit->description ?: 'Aucune description disponible.' }}</p>
                    </div>

                    <div class="mb-4">
                        <div class="row">
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-box text-success me-2"></i>
                                    <div>
                                        <small class="text-muted d-block">Stock disponible</small>
                                        <strong>{{ $produit->stock }} unité(s)</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-shipping-fast text-info me-2"></i>
                                    <div>
                                        <small class="text-muted d-block">Livraison</small>
                                        <strong>Gratuite dès 100 MAD</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($produit->stock > 0)
                        <form action="{{ route('cart.add', $produit->id_produit) }}" method="POST" class="mb-4">
                            @csrf
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="quantite" class="form-label">Quantité</label>
                                    <input type="number" class="form-control" id="quantite" name="quantite" 
                                           value="1" min="1" max="{{ $produit->stock }}" required>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                @auth('client')
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-cart-plus me-2"></i>Ajouter au panier
                                    </button>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                                        <i class="fas fa-sign-in-alt me-2"></i>Se connecter pour acheter
                                    </a>
                                @endauth
                                
                                <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-shopping-cart me-2"></i>Voir mon panier
                                </a>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Ce produit est actuellement en rupture de stock.
                        </div>
                    @endif

                    <!-- Caractéristiques -->
                    <div class="mt-4">
                        <h5>Caractéristiques</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Garantie 2 ans</li>
                            <li><i class="fas fa-check text-success me-2"></i>Livraison gratuite</li>
                            <li><i class="fas fa-check text-success me-2"></i>Support 24/7</li>
                            <li><i class="fas fa-check text-success me-2"></i>Retour sous 30 jours</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Produits similaires -->
    @if($produitsSimilaires->count() > 0)
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="fw-bold mb-4">Produits similaires</h3>
                <div class="row">
                    @foreach($produitsSimilaires as $produitSimilaire)
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm">
                                <div class="card-img-top" style="height: 200px; overflow: hidden;">
                                    @if($produitSimilaire->image)
                                        <img src="{{ asset('storage/' . $produitSimilaire->image) }}" 
                                             alt="{{ $produitSimilaire->nom }}" 
                                             class="img-fluid w-100 h-100" 
                                             style="object-fit: cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center h-100">
                                            <i class="fas fa-mobile-alt text-muted" style="font-size: 4rem;"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">{{ $produitSimilaire->nom }}</h5>
                                    <p class="card-text text-muted">{{ Str::limit($produitSimilaire->description, 100) }}</p>
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="h5 text-primary mb-0">{{ number_format($produitSimilaire->prix, 2) }} MAD</span>
                                        </div>
                                        <a href="{{ route('products.show', $produitSimilaire->id_produit) }}" class="btn btn-outline-primary w-100">
                                            <i class="fas fa-eye me-2"></i>Voir détails
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
