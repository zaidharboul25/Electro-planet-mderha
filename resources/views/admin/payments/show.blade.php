@extends('admin.layouts.app')

@section('title', 'Détails du Paiement')
@section('page-title', 'Détails du Paiement')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>
        Retour à la liste
    </a>
</div>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-credit-card me-2"></i>
                    Paiement #{{ $payment->payment_id }}
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">ID Paiement</label>
                            <p class="form-control-plaintext">#{{ $payment->payment_id }}</p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Commande associée</label>
                            <p class="form-control-plaintext">
                                <a href="{{ route('admin.orders.show', $payment->commande) }}" class="text-decoration-none">
                                    #{{ $payment->commande->order_number }}
                                </a>
                            </p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Client</label>
                            <p class="form-control-plaintext">
                                @if($payment->commande->client)
                                    {{ $payment->commande->client->prenom }} {{ $payment->commande->client->nom }}
                                    <br><small class="text-muted">{{ $payment->commande->client->email }}</small>
                                @else
                                    <span class="text-muted">Client supprimé</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Montant</label>
                            <p class="form-control-plaintext">
                                <span class="h4 text-success">{{ number_format($payment->amount, 2) }} MAD</span>
                            </p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Méthode de paiement</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-info fs-6">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</span>
                            </p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Statut</label>
                            <div>
                                @php
                                    $statusColors = [
                                        'initiated' => 'warning',
                                        'authorized' => 'info',
                                        'captured' => 'success',
                                        'failed' => 'danger',
                                        'refunded' => 'secondary'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$payment->status] ?? 'secondary' }} fs-6">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                @if($payment->transaction_id)
                    <div class="mb-3">
                        <label class="form-label fw-bold">ID Transaction</label>
                        <p class="form-control-plaintext">
                            <code>{{ $payment->transaction_id }}</code>
                        </p>
                    </div>
                @endif
                
                @if($payment->paid_at)
                    <div class="mb-3">
                        <label class="form-label fw-bold">Date de paiement</label>
                        <p class="form-control-plaintext">{{ $payment->paid_at->format('d/m/Y H:i') }}</p>
                    </div>
                @endif
                
                @if($payment->refunded_at)
                    <div class="mb-3">
                        <label class="form-label fw-bold">Remboursement</label>
                        <div class="alert alert-warning">
                            <div class="fw-bold">Montant remboursé : {{ number_format($payment->refund_amount, 2) }} MAD</div>
                            <div class="small">Date : {{ $payment->refunded_at->format('d/m/Y H:i') }}</div>
                            @if($payment->refund_reason)
                                <div class="small mt-1">
                                    <strong>Raison :</strong> {{ $payment->refund_reason }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
                
                <!-- Mise à jour du statut -->
                <hr>
                <form method="POST" action="{{ route('admin.payments.update-status', $payment) }}">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-bold">Changer le statut</label>
                            <select name="status" id="status" class="form-select">
                                <option value="initiated" {{ $payment->status == 'initiated' ? 'selected' : '' }}>Initiated</option>
                                <option value="authorized" {{ $payment->status == 'authorized' ? 'selected' : '' }}>Authorized</option>
                                <option value="captured" {{ $payment->status == 'captured' ? 'selected' : '' }}>Captured</option>
                                <option value="failed" {{ $payment->status == 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="refunded" {{ $payment->status == 'refunded' ? 'selected' : '' }}>Refunded</option>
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
    </div>
    
    <div class="col-lg-4">
        <!-- Informations de la commande -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-shopping-cart me-2"></i>
                    Commande associée
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Numéro de commande</label>
                    <p class="form-control-plaintext">
                        <a href="{{ route('admin.orders.show', $payment->commande) }}" class="text-decoration-none">
                            #{{ $payment->commande->order_number }}
                        </a>
                    </p>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Date de commande</label>
                    <p class="form-control-plaintext">{{ $payment->commande->placed_at->format('d/m/Y H:i') }}</p>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Statut de la commande</label>
                    <p class="form-control-plaintext">
                        @php
                            $orderStatusColors = [
                                'pending' => 'warning',
                                'paid' => 'info',
                                'processing' => 'primary',
                                'shipped' => 'info',
                                'delivered' => 'success',
                                'cancelled' => 'danger',
                                'returned' => 'secondary'
                            ];
                        @endphp
                        <span class="badge bg-{{ $orderStatusColors[$payment->commande->statut] ?? 'secondary' }}">
                            {{ ucfirst($payment->commande->statut) }}
                        </span>
                    </p>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Total de la commande</label>
                    <p class="form-control-plaintext">
                        <span class="fw-bold text-success">{{ number_format($payment->commande->grand_total, 2) }} MAD</span>
                    </p>
                </div>
                
                <div class="d-grid">
                    <a href="{{ route('admin.orders.show', $payment->commande) }}" class="btn btn-outline-primary">
                        <i class="fas fa-eye me-2"></i>
                        Voir la commande
                    </a>
                </div>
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
                    @if($payment->status === 'authorized')
                        <form method="POST" action="{{ route('admin.payments.validate', $payment) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-success w-100" 
                                    onclick="return confirm('Êtes-vous sûr de vouloir valider ce paiement ?')">
                                <i class="fas fa-check me-2"></i>
                                Valider le paiement
                            </button>
                        </form>
                    @elseif($payment->status === 'captured' || $payment->status === 'authorized')
                        <button class="btn btn-outline-warning w-100" data-bs-toggle="modal" data-bs-target="#refundModal">
                            <i class="fas fa-undo me-2"></i>
                            Rembourser
                        </button>
                    @else
                        <button class="btn btn-outline-success w-100" disabled>
                            <i class="fas fa-check me-2"></i>
                            Paiement validé
                        </button>
                    @endif
                    
                    <button class="btn btn-outline-info w-100" data-bs-toggle="modal" data-bs-target="#emailModal">
                        <i class="fas fa-envelope me-2"></i>
                        Envoyer un email
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de remboursement -->
<div class="modal fade" id="refundModal" tabindex="-1" aria-labelledby="refundModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.payments.refund', $payment) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="refundModalLabel">
                        <i class="fas fa-undo me-2"></i>
                        Rembourser le paiement
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="refund_reason" class="form-label fw-bold">Raison du remboursement <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="refund_reason" name="reason" rows="3" 
                                  placeholder="Expliquez la raison du remboursement..." required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="refund_amount" class="form-label fw-bold">Montant à rembourser</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="refund_amount" name="amount" 
                                   step="0.01" min="0.01" max="{{ $payment->amount }}" 
                                   value="{{ $payment->amount }}" placeholder="0.00">
                            <span class="input-group-text">MAD</span>
                        </div>
                        <small class="form-text text-muted">
                            Montant maximum : {{ number_format($payment->amount, 2) }} MAD
                        </small>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Attention :</strong> Cette action est irréversible. Le statut de la commande sera automatiquement mis à jour.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning" 
                            onclick="return confirm('Êtes-vous sûr de vouloir effectuer ce remboursement ?')">
                        <i class="fas fa-undo me-2"></i>
                        Confirmer le remboursement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal d'envoi d'email -->
<div class="modal fade" id="emailModal" tabindex="-1" aria-labelledby="emailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.payments.send-email', $payment) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="emailModalLabel">
                        <i class="fas fa-envelope me-2"></i>
                        Envoyer un email au client
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Destinataire</label>
                        <p class="form-control-plaintext">
                            @if($payment->commande && $payment->commande->client)
                                {{ $payment->commande->client->prenom }} {{ $payment->commande->client->nom }}
                                <br><small class="text-muted">{{ $payment->commande->client->email }}</small>
                            @else
                                <span class="text-danger">Client introuvable</span>
                            @endif
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email_subject" class="form-label fw-bold">Objet <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="email_subject" name="subject" 
                               placeholder="Objet de l'email..." required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email_message" class="form-label fw-bold">Message <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="email_message" name="message" rows="8" 
                                  placeholder="Votre message..." required></textarea>
                        <small class="form-text text-muted">
                            Vous pouvez utiliser des informations du paiement : 
                            <br>• Montant : {{ number_format($payment->amount, 2) }} MAD
                            <br>• Commande : #{{ $payment->commande->order_number ?? 'N/A' }}
                            <br>• ID Paiement : #{{ $payment->payment_id }}
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i>
                        Envoyer l'email
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
