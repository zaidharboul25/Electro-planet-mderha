@extends('admin.layouts.app')

@section('title', 'Gestion des Commandes')
@section('page-title', 'Gestion des Commandes')

@section('content')
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-shopping-cart me-2"></i>
            Liste des commandes
        </h6>
    </div>
    <div class="card-body">
        <!-- Filtres -->
        <div class="row mb-3">
            <div class="col-md-12">
                <form method="GET" action="{{ route('admin.orders.filter') }}" class="row g-3">
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">Tous les statuts</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Payée</option>
                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>En cours</option>
                            <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Expédiée</option>
                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Livrée</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Retournée</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="date_from" class="form-control" placeholder="Date de début" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="date_to" class="form-control" placeholder="Date de fin" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-2"></i>
                            Filtrer
                        </button>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>
                            Effacer
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        @if($orders->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Commande</th>
                            <th>Client</th>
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
                                    <small class="text-muted">ID: {{ $order->order_id }}</small>
                                </td>
                                <td>
                                    @if($order->client)
                                        <div class="fw-bold">{{ $order->client->prenom }} {{ $order->client->nom }}</div>
                                        <small class="text-muted">{{ $order->client->email }}</small>
                                    @else
                                        <span class="text-muted">Client supprimé</span>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $order->placed_at->format('d/m/Y') }}</div>
                                    <small class="text-muted">{{ $order->placed_at->format('H:i') }}</small>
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
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.orders.show', $order) }}" 
                                           class="btn btn-sm btn-outline-info" 
                                           title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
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
                <h5 class="text-muted">Aucune commande trouvée</h5>
                <p class="text-muted">Les commandes apparaîtront ici une fois que les clients auront passé des commandes.</p>
            </div>
        @endif
    </div>
</div>
@endsection
