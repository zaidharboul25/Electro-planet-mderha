@extends('admin.layouts.app')

@section('title', 'Détails de la Commande')
@section('page-title', 'Détails de la Commande')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>
        Retour à la liste
    </a>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <!-- Informations de la commande -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-shopping-cart me-2"></i>
                    Commande #{{ $order->order_number }}
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">ID Commande</label>
                            <p class="form-control-plaintext">#{{ $order->order_id }}</p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Date de commande</label>
                            <p class="form-control-plaintext">{{ $order->placed_at->format('d/m/Y H:i') }}</p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Client</label>
                            <p class="form-control-plaintext">
                                @if($order->client)
                                    {{ $order->client->prenom }} {{ $order->client->nom }}
                                    <br><small class="text-muted">{{ $order->client->email }}</small>
                                @else
                                    <span class="text-muted">Client supprimé</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Statut</label>
                            <div>
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'paid' => 'info',
                                        'processing' => 'primary',
                                        'shipped' => 'info',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger',
                                        'returned' => 'secondary'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$order->statut] ?? 'secondary' }} fs-6">
                                    {{ ucfirst($order->statut) }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Total</label>
                            <p class="form-control-plaintext">
                                <span class="h4 text-success">{{ number_format($order->grand_total, 2) }} MAD</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Mise à jour du statut -->
                <hr>
                <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <div class="col-md-6">
                            <label for="statut" class="form-label fw-bold">Changer le statut</label>
                            <select name="statut" id="statut" class="form-select">
                                <option value="pending" {{ $order->statut == 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="paid" {{ $order->statut == 'paid' ? 'selected' : '' }}>Payée</option>
                                <option value="processing" {{ $order->statut == 'processing' ? 'selected' : '' }}>En cours</option>
                                <option value="shipped" {{ $order->statut == 'shipped' ? 'selected' : '' }}>Expédiée</option>
                                <option value="delivered" {{ $order->statut == 'delivered' ? 'selected' : '' }}>Livrée</option>
                                <option value="cancelled" {{ $order->statut == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                                <option value="returned" {{ $order->statut == 'returned' ? 'selected' : '' }}>Retournée</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                Mettre à jour
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Produits commandés -->
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-box me-2"></i>
                    Produits commandés
                </h6>
            </div>
            <div class="card-body">
                @if($order->lignesCommande->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Produit</th>
                                    <th>Quantité</th>
                                    <th>Prix unitaire</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->lignesCommande as $ligne)
                                    <tr>
                                        <td>
                                            <div class="fw-bold">{{ $ligne->produit->nom ?? 'Produit supprimé' }}</div>
                                            @if($ligne->produit && $ligne->produit->description)
                                                <small class="text-muted">{{ Str::limit($ligne->produit->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">{{ $ligne->quantite }}</span>
                                        </td>
                                        <td>
                                            {{ number_format($ligne->prix_unitaire, 2) }} MAD
                                        </td>
                                        <td>
                                            <span class="fw-bold text-success">
                                                {{ number_format($ligne->quantite * $ligne->prix_unitaire, 2) }} MAD
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-light">
                                    <th colspan="3">Sous-total</th>
                                    <th>{{ number_format($order->subtotal, 2) }} MAD</th>
                                </tr>
                                @if($order->tax > 0)
                                    <tr>
                                        <td colspan="3">Taxes</td>
                                        <td>{{ number_format($order->tax, 2) }} MAD</td>
                                    </tr>
                                @endif
                                @if($order->shipping_cost > 0)
                                    <tr>
                                        <td colspan="3">Frais de livraison</td>
                                        <td>{{ number_format($order->shipping_cost, 2) }} MAD</td>
                                    </tr>
                                @endif
                                @if($order->discount_total > 0)
                                    <tr>
                                        <td colspan="3">Remise</td>
                                        <td class="text-success">-{{ number_format($order->discount_total, 2) }} MAD</td>
                                    </tr>
                                @endif
                                <tr class="table-success">
                                    <th colspan="3">Total</th>
                                    <th>{{ number_format($order->grand_total, 2) }} MAD</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-box fa-2x text-muted mb-2"></i>
                        <p class="text-muted">Aucun produit dans cette commande</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Paiements -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-credit-card me-2"></i>
                    Paiements
                </h6>
            </div>
            <div class="card-body">
                @if($order->payments->count() > 0)
                    @foreach($order->payments as $payment)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold">{{ ucfirst($payment->payment_method) }}</div>
                                    <small class="text-muted">{{ number_format($payment->amount, 2) }} MAD</small>
                                </div>
                                <div>
                                    @php
                                        $paymentStatusColors = [
                                            'initiated' => 'warning',
                                            'authorized' => 'info',
                                            'captured' => 'success',
                                            'failed' => 'danger',
                                            'refunded' => 'secondary'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $paymentStatusColors[$payment->status] ?? 'secondary' }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </div>
                            </div>
                            @if($payment->transaction_id)
                                <small class="text-muted">ID: {{ $payment->transaction_id }}</small>
                            @endif
                            @if($payment->paid_at)
                                <br><small class="text-muted">Payé le: {{ $payment->paid_at->format('d/m/Y H:i') }}</small>
                            @endif
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-credit-card fa-2x text-muted mb-2"></i>
                        <p class="text-muted">Aucun paiement enregistré</p>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Actions rapides -->
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-tools me-2"></i>
                    Actions
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.payments.index') }}?order_id={{ $order->order_id }}" class="btn btn-outline-info">
                        <i class="fas fa-credit-card me-2"></i>
                        Voir les paiements
                    </a>
                    <a href="{{ route('admin.orders.email-form', $order) }}" class="btn btn-outline-warning">
                        <i class="fas fa-envelope me-2"></i>
                        Envoyer un email
                    </a>
                    <a href="{{ route('admin.orders.invoice', $order) }}" class="btn btn-outline-danger">
                        <i class="fas fa-file-pdf me-2"></i>
                        Générer facture
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
