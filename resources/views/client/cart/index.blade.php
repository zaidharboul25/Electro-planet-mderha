@extends('layouts.client')

@section('title', 'Mon Panier')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="display-5 fw-bold mb-4">
                <i class="fas fa-shopping-cart me-3"></i>Mon Panier
            </h1>
        </div>
    </div>

    @if(count($produits) > 0)
        <div class="row">
            <!-- Liste des produits -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        @foreach($produits as $item)
                            <div class="row align-items-center py-3 border-bottom">
                                <div class="col-md-2">
                                    @if($item['produit']->image)
                                        <img src="{{ asset('storage/' . $item['produit']->image) }}" 
                                             alt="{{ $item['produit']->nom }}" 
                                             class="img-fluid rounded" 
                                             style="max-height: 80px; object-fit: cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center rounded" 
                                             style="height: 80px;">
                                            <i class="fas fa-mobile-alt text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <h5 class="mb-1">{{ $item['produit']->nom }}</h5>
                                    @if($item['produit']->category)
                                        <small class="text-muted">{{ $item['produit']->category->name }}</small>
                                    @endif
                                </div>
                                <div class="col-md-2">
                                    <span class="h6">{{ number_format($item['produit']->prix, 2) }} MAD</span>
                                </div>
                                <div class="col-md-2">
                                    <form action="{{ route('cart.update', $item['produit']->id_produit) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <div class="input-group">
                                            <input type="number" name="quantite" value="{{ $item['quantite'] }}" 
                                                   min="1" max="{{ $item['produit']->stock }}" 
                                                   class="form-control" style="width: 70px;">
                                            <button type="submit" class="btn btn-outline-secondary btn-sm">
                                                <i class="fas fa-sync"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                <div class="col-md-2">
                                    <span class="h6 text-primary">{{ number_format($item['total'], 2) }} MAD</span>
                                </div>
                                <div class="col-md-1 text-end">
                                    <form action="{{ route('cart.remove', $item['produit']->id_produit) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Actions du panier -->
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                                <i class="fas fa-arrow-left me-2"></i>Continuer mes achats
                            </a>
                            <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" 
                                        onclick="return confirm('Êtes-vous sûr de vouloir vider votre panier ?')">
                                    <i class="fas fa-trash me-2"></i>Vider le panier
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Résumé de la commande -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 100px;">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-receipt me-2"></i>Résumé de la commande
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Sous-total ({{ count($produits) }} article(s))</span>
                            <span>{{ number_format($total, 2) }} MAD</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>TVA (10%)</span>
                            <span>{{ number_format($total * 0.1, 2) }} MAD</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Frais de port</span>
                            <span>{{ $total > 100 ? 'Gratuit' : '10.00 MAD' }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total</strong>
                            <strong class="text-primary">{{ number_format($total + ($total * 0.1) + ($total > 100 ? 0 : 10), 2) }} MAD</strong>
                        </div>

                        @auth('client')
                            <form action="{{ route('order.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="shipping_address" class="form-label">Adresse de livraison</label>
                                    <textarea class="form-control" id="shipping_address" name="shipping_address" 
                                              rows="3" placeholder="Entrez votre adresse de livraison" required>{{ Auth::guard('client')->user()->adresse }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-success w-100 btn-lg">
                                    <i class="fas fa-credit-card me-2"></i>Passer la commande
                                </button>
                            </form>
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Vous devez être connecté pour passer commande.
                            </div>
                            <div class="d-grid gap-2">
                                <a href="{{ route('login') }}" class="btn btn-primary">
                                    <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                                </a>
                                <a href="{{ route('register') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-user-plus me-2"></i>Créer un compte
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Panier vide -->
        <div class="row">
            <div class="col-12 text-center">
                <div class="card">
                    <div class="card-body py-5">
                        <i class="fas fa-shopping-cart text-muted mb-4" style="font-size: 5rem;"></i>
                        <h3>Votre panier est vide</h3>
                        <p class="text-muted mb-4">Découvrez nos produits et ajoutez-les à votre panier pour commencer vos achats.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-shopping-bag me-2"></i>Découvrir nos produits
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
