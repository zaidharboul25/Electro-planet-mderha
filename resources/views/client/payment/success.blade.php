@extends('layouts.client')

@section('title', 'Paiement réussi')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Message de succès -->
            <div class="card border-success">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
                    </div>
                    <h1 class="display-6 fw-bold text-success mb-3">Paiement réussi !</h1>
                    <p class="lead mb-4">Votre commande a été confirmée et votre paiement a été traité avec succès.</p>
                    
                    <!-- Informations de la commande -->
                    <div class="bg-light p-4 rounded mb-4">
                        <h5 class="fw-bold mb-3">Détails de votre commande</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Numéro de commande :</strong><br>{{ $commande->order_number }}</p>
                                <p><strong>Date de commande :</strong><br>{{ $commande->placed_at->format('d/m/Y à H:i') }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Montant payé :</strong><br>{{ number_format($payment->amount, 2) }} MAD</p>
                                <p><strong>Méthode de paiement :</strong><br>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</p>
                            </div>
                        </div>
                        @if($payment->transaction_id)
                            <p><strong>ID Transaction :</strong><br><code>{{ $payment->transaction_id }}</code></p>
                        @endif
                    </div>

                    <!-- Prochaines étapes -->
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Prochaines étapes :</h6>
                        <ul class="list-unstyled mb-0">
                            <li><i class="fas fa-envelope me-2"></i>Vous recevrez un email de confirmation sous peu</li>
                            <li><i class="fas fa-truck me-2"></i>Votre commande sera préparée et expédiée</li>
                            <li><i class="fas fa-bell me-2"></i>Vous serez notifié à chaque étape</li>
                        </ul>
                    </div>

                    <!-- Actions -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="{{ route('orders.show', $commande->order_id) }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-eye me-2"></i>Voir ma commande
                        </a>
                        <a href="{{ route('client.dashboard') }}" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-tachometer-alt me-2"></i>Mon Dashboard
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-success btn-lg">
                            <i class="fas fa-shopping-bag me-2"></i>Continuer mes achats
                        </a>
                    </div>
                </div>
            </div>

            <!-- Informations utiles -->
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <i class="fas fa-headset text-primary fa-2x mb-2"></i>
                            <h6>Support client</h6>
                            <small class="text-muted">Besoin d'aide ? Contactez-nous 24/7</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <i class="fas fa-shipping-fast text-success fa-2x mb-2"></i>
                            <h6>Livraison rapide</h6>
                            <small class="text-muted">Livraison gratuite dès 100 MAD</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <i class="fas fa-undo text-info fa-2x mb-2"></i>
                            <h6>Retour facile</h6>
                            <small class="text-muted">Retour sous 30 jours</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
