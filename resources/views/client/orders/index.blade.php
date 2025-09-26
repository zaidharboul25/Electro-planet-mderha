@extends('layouts.client')

@section('title', 'Mes Commandes')

@section('content')
<div class="container my-5">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-5 fw-bold">
                <i class="fas fa-list me-3"></i>Mes Commandes
            </h1>
            <p class="lead">Suivez l'état de vos commandes</p>
        </div>
    </div>

    @if($commandes->count() > 0)
        <!-- Liste des commandes -->
        <div class="row">
            @foreach($commandes as $commande)
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-0">
                                        <i class="fas fa-receipt me-2"></i>
                                        Commande #{{ $commande->order_number }}
                                    </h5>
                                    <small class="text-muted">
                                        Passée le {{ $commande->placed_at->format('d/m/Y à H:i') }}
                                    </small>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <span class="badge bg-{{ 
                                        $commande->statut === 'delivered' ? 'success' : 
                                        ($commande->statut === 'processing' || $commande->statut === 'shipped' ? 'info' : 
                                        ($commande->statut === 'cancelled' ? 'danger' : 'warning')) 
                                    }} fs-6">
                                        {{ ucfirst($commande->statut) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <!-- Articles de la commande -->
                                    <h6>Articles commandés :</h6>
                                    <div class="row">
                                        @foreach($commande->lignesCommande as $ligne)
                                            <div class="col-md-6 mb-2">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0">
                                                        @if($ligne->produit->image)
                                                            <img src="{{ asset('storage/' . $ligne->produit->image) }}" 
                                                                 alt="{{ $ligne->produit->nom }}" 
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
                                                        <h6 class="mb-1">{{ $ligne->produit->nom }}</h6>
                                                        <small class="text-muted">
                                                            {{ $ligne->quantite }} × {{ number_format($ligne->prix_unitaire, 2) }} MAD
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <!-- Détails financiers -->
                                    <div class="bg-light p-3 rounded">
                                        <h6>Détails de la commande :</h6>
                                        <div class="d-flex justify-content-between mb-1">
                                            <span>Sous-total :</span>
                                            <span>{{ number_format($commande->subtotal, 2) }} MAD</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-1">
                                            <span>TVA :</span>
                                            <span>{{ number_format($commande->tax, 2) }} MAD</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-1">
                                            <span>Livraison :</span>
                                            <span>{{ $commande->shipping_cost > 0 ? number_format($commande->shipping_cost, 2) . ' MAD' : 'Gratuit' }}</span>
                                        </div>
                                        <hr>
                                        <div class="d-flex justify-content-between">
                                            <strong>Total :</strong>
                                            <strong class="text-primary">{{ number_format($commande->grand_total, 2) }} MAD</strong>
                                        </div>
                                    </div>
                                    
                                    <!-- Actions -->
                                    <div class="mt-3">
                                        <a href="{{ route('orders.show', $commande->order_id) }}" class="btn btn-primary w-100">
                                            <i class="fas fa-eye me-2"></i>Voir les détails
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="row">
            <div class="col-12">
                {{ $commandes->links() }}
            </div>
        </div>
    @else
        <!-- Aucune commande -->
        <div class="row">
            <div class="col-12 text-center">
                <div class="card">
                    <div class="card-body py-5">
                        <i class="fas fa-shopping-bag text-muted mb-4" style="font-size: 5rem;"></i>
                        <h3>Aucune commande</h3>
                        <p class="text-muted mb-4">Vous n'avez pas encore passé de commande. Découvrez nos produits et commencez vos achats !</p>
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
