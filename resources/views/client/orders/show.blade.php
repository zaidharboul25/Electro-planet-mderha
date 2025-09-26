@extends('layouts.client')

@section('title', 'Détails de la commande #' . $commande->order_number)

@section('content')
<div class="container my-5">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('client.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Mes Commandes</a></li>
                    <li class="breadcrumb-item active">Commande #{{ $commande->order_number }}</li>
                </ol>
            </nav>
            
            <h1 class="display-5 fw-bold">
                <i class="fas fa-receipt me-3"></i>Commande #{{ $commande->order_number }}
            </h1>
        </div>
    </div>

    <div class="row">
        <!-- Informations de la commande -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informations de la commande
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Numéro de commande :</strong> {{ $commande->order_number }}</p>
                            <p><strong>Date de commande :</strong> {{ $commande->placed_at->format('d/m/Y à H:i') }}</p>
                            <p><strong>Statut :</strong> 
                                <span class="badge bg-{{ 
                                    $commande->statut === 'delivered' ? 'success' : 
                                    ($commande->statut === 'processing' || $commande->statut === 'shipped' ? 'info' : 
                                    ($commande->statut === 'cancelled' ? 'danger' : 'warning')) 
                                }}">
                                    {{ ucfirst($commande->statut) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Dernière mise à jour :</strong> {{ $commande->updated_at->format('d/m/Y à H:i') }}</p>
                            @if($commande->payments->count() > 0)
                                <p><strong>Paiement :</strong> 
                                    @foreach($commande->payments as $payment)
                                        <span class="badge bg-{{ $payment->status === 'captured' ? 'success' : ($payment->status === 'failed' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    @endforeach
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Articles de la commande -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-shopping-bag me-2"></i>Articles commandés
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Prix unitaire</th>
                                    <th>Quantité</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($commande->lignesCommande as $ligne)
                                    <tr>
                                        <td>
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
                                                <div class="flex-grow-1 ms-3">
                                                    <h6 class="mb-1">{{ $ligne->produit->nom }}</h6>
                                                    @if($ligne->produit->category)
                                                        <small class="text-muted">{{ $ligne->produit->category->name }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ number_format($ligne->prix_unitaire, 2) }} MAD</td>
                                        <td>{{ $ligne->quantite }}</td>
                                        <td><strong>{{ number_format($ligne->prix_unitaire * $ligne->quantite, 2) }} MAD</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Résumé et paiement -->
        <div class="col-lg-4">
            <!-- Résumé financier -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-calculator me-2"></i>Résumé de la commande
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sous-total :</span>
                        <span>{{ number_format($commande->subtotal, 2) }} MAD</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>TVA (10%) :</span>
                        <span>{{ number_format($commande->tax, 2) }} MAD</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Frais de livraison :</span>
                        <span>{{ $commande->shipping_cost > 0 ? number_format($commande->shipping_cost, 2) . ' MAD' : 'Gratuit' }}</span>
                    </div>
                    @if($commande->discount_total > 0)
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>Remise :</span>
                            <span>-{{ number_format($commande->discount_total, 2) }} MAD</span>
                        </div>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total :</strong>
                        <strong class="text-primary">{{ number_format($commande->grand_total, 2) }} MAD</strong>
                    </div>
                </div>
            </div>

            <!-- Informations de paiement -->
            @if($commande->payments->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-credit-card me-2"></i>Informations de paiement
                        </h5>
                    </div>
                    <div class="card-body">
                        @foreach($commande->payments as $payment)
                            <div class="mb-3">
                                <p><strong>Méthode :</strong> {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</p>
                                <p><strong>Statut :</strong> 
                                    <span class="badge bg-{{ $payment->status === 'captured' ? 'success' : ($payment->status === 'failed' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </p>
                                <p><strong>Montant :</strong> {{ number_format($payment->amount, 2) }} MAD</p>
                                @if($payment->transaction_id)
                                    <p><strong>ID Transaction :</strong> {{ $payment->transaction_id }}</p>
                                @endif
                                @if($payment->paid_at)
                                    <p><strong>Payé le :</strong> {{ $payment->paid_at->format('d/m/Y à H:i') }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div class="card mt-4">
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('orders.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Retour aux commandes
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-primary">
                            <i class="fas fa-shopping-bag me-2"></i>Continuer mes achats
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
