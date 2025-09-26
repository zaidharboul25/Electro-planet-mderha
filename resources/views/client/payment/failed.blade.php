@extends('layouts.client')

@section('title', 'Paiement échoué')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Message d'échec -->
            <div class="card border-danger">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-times-circle text-danger" style="font-size: 5rem;"></i>
                    </div>
                    <h1 class="display-6 fw-bold text-danger mb-3">Paiement échoué</h1>
                    <p class="lead mb-4">Nous n'avons pas pu traiter votre paiement. Veuillez réessayer ou utiliser une autre méthode de paiement.</p>
                    
                    <!-- Informations de la commande -->
                    <div class="bg-light p-4 rounded mb-4">
                        <h5 class="fw-bold mb-3">Détails de la commande</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Numéro de commande :</strong><br>{{ $commande->order_number }}</p>
                                <p><strong>Date de commande :</strong><br>{{ $commande->placed_at->format('d/m/Y à H:i') }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Montant :</strong><br>{{ number_format($payment->amount, 2) }} MAD</p>
                                <p><strong>Méthode tentée :</strong><br>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</p>
                            </div>
                        </div>
                        @if($payment->transaction_id)
                            <p><strong>ID Transaction :</strong><br><code>{{ $payment->transaction_id }}</code></p>
                        @endif
                    </div>

                    <!-- Causes possibles -->
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle me-2"></i>Causes possibles :</h6>
                        <ul class="list-unstyled mb-0">
                            <li><i class="fas fa-credit-card me-2"></i>Fonds insuffisants sur votre compte</li>
                            <li><i class="fas fa-ban me-2"></i>Carte bloquée ou expirée</li>
                            <li><i class="fas fa-wifi me-2"></i>Problème de connexion temporaire</li>
                            <li><i class="fas fa-shield-alt me-2"></i>Protection anti-fraude activée</li>
                        </ul>
                    </div>

                    <!-- Actions -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="{{ route('payment.create', $commande->order_id) }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-redo me-2"></i>Réessayer le paiement
                        </a>
                        <a href="{{ route('client.dashboard') }}" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-tachometer-alt me-2"></i>Mon Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <!-- Aide et support -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fas fa-headset text-primary fa-2x mb-2"></i>
                            <h6>Besoin d'aide ?</h6>
                            <p class="text-muted mb-3">Notre équipe support est disponible 24/7 pour vous aider.</p>
                            <a href="mailto:support@electroshop.com" class="btn btn-outline-primary">
                                <i class="fas fa-envelope me-2"></i>Contactez le support
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fas fa-credit-card text-success fa-2x mb-2"></i>
                            <h6>Autres méthodes de paiement</h6>
                            <p class="text-muted mb-3">Essayez une autre méthode de paiement ou contactez votre banque.</p>
                            <a href="{{ route('payment.create', $commande->order_id) }}" class="btn btn-outline-success">
                                <i class="fas fa-exchange-alt me-2"></i>Changer de méthode
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
