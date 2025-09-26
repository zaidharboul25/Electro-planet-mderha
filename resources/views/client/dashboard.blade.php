@extends('layouts.client')

@section('title', 'Mon Dashboard')

@section('content')
<div class="container my-5">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-5 fw-bold">
                <i class="fas fa-tachometer-alt me-3"></i>Mon Dashboard
            </h1>
            <p class="lead">Bienvenue, {{ $client->prenom }} {{ $client->nom }} !</p>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-5">
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Total Commandes</h6>
                            <h3 class="mb-0">{{ $totalCommandes }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-shopping-bag fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Total Dépensé</h6>
                            <h3 class="mb-0">{{ number_format($totalDepense, 2) }} MAD</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-money-bill-wave fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Articles dans le panier</h6>
                            <h3 class="mb-0">{{ \App\Http\Controllers\CartController::getCartCount() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-shopping-cart fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Membre depuis</h6>
                            <h6 class="mb-0">{{ $client->created_at ? $client->created_at->format('M Y') : 'N/A' }}</h6>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="row mb-5">
        <div class="col-12">
            <h4 class="fw-bold mb-3">Actions rapides</h4>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary w-100">
                <i class="fas fa-shopping-bag fa-2x d-block mb-2"></i>
                Voir les produits
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('cart.index') }}" class="btn btn-outline-success w-100">
                <i class="fas fa-shopping-cart fa-2x d-block mb-2"></i>
                Mon panier
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('orders.index') }}" class="btn btn-outline-info w-100">
                <i class="fas fa-list fa-2x d-block mb-2"></i>
                Mes commandes
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('client.profile') }}" class="btn btn-outline-warning w-100">
                <i class="fas fa-user fa-2x d-block mb-2"></i>
                Mon profil
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Dernières commandes -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>Dernières commandes
                    </h5>
                </div>
                <div class="card-body">
                    @if($dernieresCommandes->count() > 0)
                        @foreach($dernieresCommandes as $commande)
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div>
                                    <h6 class="mb-1">Commande #{{ $commande->order_number }}</h6>
                                    <small class="text-muted">{{ $commande->placed_at->format('d/m/Y H:i') }}</small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-{{ $commande->statut === 'delivered' ? 'success' : ($commande->statut === 'processing' ? 'info' : 'warning') }}">
                                        {{ ucfirst($commande->statut) }}
                                    </span>
                                    <div class="mt-1">
                                        <strong>{{ number_format($commande->grand_total, 2) }} MAD</strong>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="text-center mt-3">
                            <a href="{{ route('orders.index') }}" class="btn btn-primary btn-sm">
                                Voir toutes les commandes
                            </a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-shopping-bag text-muted fa-3x mb-3"></i>
                            <p class="text-muted">Aucune commande pour le moment</p>
                            <a href="{{ route('products.index') }}" class="btn btn-primary">
                                Commencer mes achats
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Produits populaires -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-fire me-2"></i>Produits populaires
                    </h5>
                </div>
                <div class="card-body">
                    @if($produitsPopulaires->count() > 0)
                        <div class="row">
                            @foreach($produitsPopulaires->take(4) as $produit)
                                <div class="col-6 mb-3">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            @if($produit->image)
                                                <img src="{{ asset('storage/' . $produit->image) }}" 
                                                     alt="{{ $produit->nom }}" 
                                                     class="rounded" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center rounded" 
                                                     style="width: 50px; height: 50px;">
                                                    <i class="fas fa-mobile-alt text-muted"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1 ms-2">
                                            <h6 class="mb-1">{{ Str::limit($produit->nom, 20) }}</h6>
                                            <small class="text-primary">{{ number_format($produit->prix, 2) }} MAD</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">
                                Voir tous les produits
                            </a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-box text-muted fa-3x mb-3"></i>
                            <p class="text-muted">Aucun produit disponible</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Catégories -->
    @if($categories->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-tags me-2"></i>Nos catégories
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($categories as $category)
                                <div class="col-md-3 mb-3">
                                    <div class="text-center">
                                        <i class="fas fa-folder text-primary fa-2x mb-2"></i>
                                        <h6>{{ $category->name }}</h6>
                                        <small class="text-muted">{{ $category->produits->count() }} produit(s)</small>
                                        <div class="mt-2">
                                            <a href="{{ route('products.index', ['category' => $category->category_id]) }}" 
                                               class="btn btn-outline-primary btn-sm">
                                                Voir les produits
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
