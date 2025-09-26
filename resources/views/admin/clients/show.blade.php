@extends('admin.layouts.app')

@section('title', 'Détails du Client')
@section('page-title', 'Détails du Client')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>
        Retour à la liste
    </a>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-user me-2"></i>
                    Informations personnelles
                </h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-user fa-2x"></i>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Nom complet</label>
                    <p class="form-control-plaintext">{{ $client->prenom }} {{ $client->nom }}</p>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <p class="form-control-plaintext">
                        <a href="mailto:{{ $client->email }}" class="text-decoration-none">
                            {{ $client->email }}
                        </a>
                    </p>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Téléphone</label>
                    <p class="form-control-plaintext">
                        @if($client->telephone)
                            <a href="tel:{{ $client->telephone }}" class="text-decoration-none">
                                {{ $client->telephone }}
                            </a>
                        @else
                            <span class="text-muted">Non renseigné</span>
                        @endif
                    </p>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Adresse</label>
                    <p class="form-control-plaintext">
                        {{ $client->adresse ?: 'Non renseignée' }}
                    </p>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">ID Client</label>
                    <p class="form-control-plaintext">#{{ $client->id_client }}</p>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-bar me-2"></i>
                    Statistiques
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h5 class="text-primary mb-0">{{ $client->commandes->count() }}</h5>
                            <small class="text-muted">Commandes</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h5 class="text-success mb-0">
                            {{ number_format($client->commandes->sum('grand_total'), 2) }} MAD
                        </h5>
                        <small class="text-muted">Total dépensé</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-shopping-cart me-2"></i>
                    Historique des commandes
                </h6>
            </div>
            <div class="card-body">
                @if($orders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Commande</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                    <th>Total</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        <td>
                                            <div class="fw-bold">#{{ $order->order_number }}</div>
                                        </td>
                                        <td>
                                            {{ $order->placed_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td>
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
                                            <span class="badge bg-{{ $statusColors[$order->statut] ?? 'secondary' }}">
                                                {{ ucfirst($order->statut) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-success">{{ number_format($order->grand_total, 2) }} MAD</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.orders.show', $order) }}" 
                                               class="btn btn-sm btn-outline-info" 
                                               title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $orders->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Aucune commande</h5>
                        <p class="text-muted">Ce client n'a pas encore passé de commande.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
