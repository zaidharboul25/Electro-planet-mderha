@extends('layouts.client')

@section('title', 'Accueil')

@section('content')
<!-- Hero Section -->
<section class="bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Bienvenue chez E-Shop</h1>
                <p class="lead mb-4">Découvrez notre sélection de téléphones, ordinateurs et accessoires technologiques de qualité. Des prix imbattables et un service client exceptionnel.</p>
                <a href="#produits" class="btn btn-light btn-lg">
                    <i class="fas fa-shopping-bag me-2"></i>Découvrir nos produits
                </a>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-laptop-code" style="font-size: 15rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-shipping-fast text-primary mb-3" style="font-size: 3rem;"></i>
                        <h5 class="card-title">Livraison Rapide</h5>
                        <p class="card-text">Livraison gratuite en 24h pour toute commande supérieure à 500 MAD.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-shield-alt text-primary mb-3" style="font-size: 3rem;"></i>
                        <h5 class="card-title">Garantie 2 Ans</h5>
                        <p class="card-text">Tous nos produits sont garantis 2 ans avec service après-vente inclus.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-headset text-primary mb-3" style="font-size: 3rem;"></i>
                        <h5 class="card-title">Support 24/7</h5>
                        <p class="card-text">Notre équipe est disponible 24h/24 pour vous accompagner.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section id="produits" class="py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold">Nos Produits</h2>
                <p class="lead">Découvrez notre sélection de produits technologiques</p>
            </div>
        </div>
        
        @if($produits->count() > 0)
            <div class="row">
                @foreach($produits as $produit)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card product-card h-100 shadow-sm">
                            <div class="card-img-top" style="height: 200px; overflow: hidden;">
                                @if($produit->image)
                                    <img src="{{ asset('storage/' . $produit->image) }}" 
                                         alt="{{ $produit->nom }}" 
                                         class="img-fluid w-100 h-100" 
                                         style="object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center h-100">
                                        <i class="fas fa-mobile-alt text-muted" style="font-size: 4rem;"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $produit->nom }}</h5>
                                <p class="card-text text-muted">{{ Str::limit($produit->description, 100) }}</p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="h4 text-primary mb-0">{{ number_format($produit->prix, 2) }} MAD</span>
                                        @if($produit->category)
                                            <span class="badge bg-secondary">{{ $produit->category->name }}</span>
                                        @endif
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <i class="fas fa-box me-1"></i>Stock: {{ $produit->stock }}
                                        </small>
                                    </div>
                                    <a href="{{ route('products.show', $produit->id_produit) }}" class="btn btn-primary w-100 mt-3">
                                        <i class="fas fa-eye me-2"></i>Voir détails
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="row">
                <div class="col-12 text-center">
                    <div class="card">
                        <div class="card-body py-5">
                            <i class="fas fa-box-open text-muted mb-3" style="font-size: 4rem;"></i>
                            <h4>Aucun produit disponible</h4>
                            <p class="text-muted">Nous travaillons pour ajouter de nouveaux produits bientôt !</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Categories Section -->
@if($categories->count() > 0)
<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h3 class="fw-bold">Nos Catégories</h3>
                <p class="text-muted">Explorez nos différentes catégories de produits</p>
            </div>
        </div>
        <div class="row">
            @foreach($categories as $category)
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-tags text-primary mb-3" style="font-size: 2.5rem;"></i>
                            <h5 class="card-title">{{ $category->name }}</h5>
                            <p class="card-text text-muted">{{ $category->produits->count() }} produit(s)</p>
                            <a href="{{ route('products.index', ['category' => $category->category_id]) }}" class="btn btn-outline-primary">Voir les produits</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="bg-dark text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h3 class="fw-bold mb-3">Prêt à faire vos achats ?</h3>
                <p class="mb-0">Rejoignez des milliers de clients satisfaits et découvrez nos offres exceptionnelles.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                @auth('client')
                    <a href="{{ route('client.dashboard') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-tachometer-alt me-2"></i>Mon Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg me-3">
                        <i class="fas fa-user-plus me-2"></i>S'inscrire
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                    </a>
                @endauth
            </div>
        </div>
    </div>
</section>
@endsection
