@extends('admin.layouts.app')

@section('title', 'Gestion des Paiements')
@section('page-title', 'Gestion des Paiements')

@section('content')
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-credit-card me-2"></i>
            Liste des paiements
        </h6>
    </div>
    <div class="card-body">
        <!-- Filtres -->
        <div class="row mb-3">
            <div class="col-md-12">
                <form method="GET" action="{{ route('admin.payments.filter') }}" class="row g-3">
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">Tous les statuts</option>
                            <option value="initiated" {{ request('status') == 'initiated' ? 'selected' : '' }}>Initiated</option>
                            <option value="authorized" {{ request('status') == 'authorized' ? 'selected' : '' }}>Authorized</option>
                            <option value="captured" {{ request('status') == 'captured' ? 'selected' : '' }}>Captured</option>
                            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                            <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="method" class="form-select">
                            <option value="">Toutes les méthodes</option>
                            <option value="credit_card" {{ request('method') == 'credit_card' ? 'selected' : '' }}>Carte de crédit</option>
                            <option value="paypal" {{ request('method') == 'paypal' ? 'selected' : '' }}>PayPal</option>
                            <option value="bank_transfer" {{ request('method') == 'bank_transfer' ? 'selected' : '' }}>Virement bancaire</option>
                            <option value="cash" {{ request('method') == 'cash' ? 'selected' : '' }}>Espèces</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="date_from" class="form-control" placeholder="Date de début" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="date_to" class="form-control" placeholder="Date de fin" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-12 mt-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-2"></i>
                            Filtrer
                        </button>
                        <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>
                            Effacer
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        @if($payments->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Commande</th>
                            <th>Client</th>
                            <th>Méthode</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                            <tr>
                                <td>#{{ $payment->payment_id }}</td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $payment->commande) }}" class="text-decoration-none">
                                        #{{ $payment->commande->order_number }}
                                    </a>
                                </td>
                                <td>
                                    @if($payment->commande->client)
                                        <div class="fw-bold">{{ $payment->commande->client->prenom }} {{ $payment->commande->client->nom }}</div>
                                        <small class="text-muted">{{ $payment->commande->client->email }}</small>
                                    @else
                                        <span class="text-muted">Client supprimé</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-success">{{ number_format($payment->amount, 2) }} MAD</span>
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'initiated' => 'warning',
                                            'authorized' => 'info',
                                            'captured' => 'success',
                                            'failed' => 'danger',
                                            'refunded' => 'secondary'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$payment->status] ?? 'secondary' }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($payment->paid_at)
                                        <div>{{ $payment->paid_at->format('d/m/Y') }}</div>
                                        <small class="text-muted">{{ $payment->paid_at->format('H:i') }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.payments.show', $payment) }}" 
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
                {{ $payments->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-credit-card fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Aucun paiement trouvé</h5>
                <p class="text-muted">Les paiements apparaîtront ici une fois que les clients auront effectué des paiements.</p>
            </div>
        @endif
    </div>
</div>
@endsection
