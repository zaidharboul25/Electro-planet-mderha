@extends('layouts.client')

@section('title', 'Paiement - Commande #' . $commande->order_number)

@section('content')
<div class="container my-5">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('client.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('cart.index') }}">Panier</a></li>
                    <li class="breadcrumb-item active">Paiement</li>
                </ol>
            </nav>
            
            <h1 class="display-5 fw-bold">
                <i class="fas fa-credit-card me-3"></i>Finaliser votre commande
            </h1>
            <p class="lead">Commande #{{ $commande->order_number }}</p>
        </div>
    </div>

    <div class="row">
        <!-- Formulaire de paiement -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-lock me-2"></i>Informations de paiement sécurisées
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('payment.process', $commande->order_id) }}" method="POST" id="paymentForm">
                        @csrf
                        
                        <!-- Méthode de paiement -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Méthode de paiement</h6>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="card payment-method-card" onclick="selectPaymentMethod('carte_bancaire')">
                                        <div class="card-body text-center">
                                            <i class="fas fa-credit-card fa-2x text-primary mb-2"></i>
                                            <h6>Carte bancaire</h6>
                                            <input type="radio" name="payment_method" value="carte_bancaire" id="carte_bancaire" class="d-none" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="card payment-method-card" onclick="selectPaymentMethod('paypal')">
                                        <div class="card-body text-center">
                                            <i class="fab fa-paypal fa-2x text-primary mb-2"></i>
                                            <h6>PayPal</h6>
                                            <input type="radio" name="payment_method" value="paypal" id="paypal" class="d-none" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="card payment-method-card" onclick="selectPaymentMethod('paybox')">
                                        <div class="card-body text-center">
                                            <i class="fas fa-mobile-alt fa-2x text-primary mb-2"></i>
                                            <h6>PayBox</h6>
                                            <input type="radio" name="payment_method" value="paybox" id="paybox" class="d-none" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations de carte bancaire (masquées par défaut) -->
                        <div id="cardDetails" class="mb-4" style="display: none;">
                            <h6 class="fw-bold mb-3">Informations de carte bancaire</h6>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="card_number" class="form-label">Numéro de carte</label>
                                    <input type="text" class="form-control" id="card_number" name="card_number" 
                                           placeholder="1234 5678 9012 3456" maxlength="19">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="expiry_date" class="form-label">Date d'expiration</label>
                                    <input type="text" class="form-control" id="expiry_date" name="expiry_date" 
                                           placeholder="MM/AA" maxlength="5">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="cvv" class="form-label">CVV</label>
                                    <input type="text" class="form-control" id="cvv" name="cvv" 
                                           placeholder="123" maxlength="3">
                                </div>
                            </div>
                        </div>

                        <!-- Bouton de paiement -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg" id="payButton">
                                <i class="fas fa-lock me-2"></i>
                                Payer {{ number_format($commande->grand_total, 2) }} MAD
                            </button>
                        </div>
                    </form>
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
                    <!-- Articles -->
                    <div class="mb-3">
                        <h6>Articles :</h6>
                        @foreach($commande->lignesCommande as $ligne)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <small>{{ $ligne->produit->nom }}</small>
                                    <br>
                                    <small class="text-muted">{{ $ligne->quantite }} × {{ number_format($ligne->prix_unitaire, 2) }} MAD</small>
                                </div>
                                <strong>{{ number_format($ligne->prix_unitaire * $ligne->quantite, 2) }} MAD</strong>
                            </div>
                        @endforeach
                    </div>

                    <!-- Totaux -->
                    <hr>
                    <div class="d-flex justify-content-between mb-1">
                        <span>Sous-total :</span>
                        <span>{{ number_format($commande->subtotal, 2) }} MAD</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>TVA (10%) :</span>
                        <span>{{ number_format($commande->tax, 2) }} MAD</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>Livraison :</span>
                        <span>{{ $commande->shipping_cost > 0 ? number_format($commande->shipping_cost, 2) . ' MAD' : 'Gratuit' }}</span>
                    </div>
                    @if($commande->discount_total > 0)
                        <div class="d-flex justify-content-between mb-1 text-success">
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

            <!-- Sécurité -->
            <div class="card mt-3">
                <div class="card-body text-center">
                    <i class="fas fa-shield-alt text-success fa-2x mb-2"></i>
                    <h6>Paiement sécurisé</h6>
                    <small class="text-muted">
                        Vos informations de paiement sont protégées par un cryptage SSL 256 bits.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .payment-method-card {
        cursor: pointer;
        transition: all 0.2s;
        border: 2px solid #dee2e6;
    }
    .payment-method-card:hover {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    .payment-method-card.selected {
        border-color: #007bff;
        background-color: rgba(0, 123, 255, 0.1);
    }
</style>
@endpush

@push('scripts')
<script>
    function selectPaymentMethod(method) {
        // Désélectionner toutes les cartes
        document.querySelectorAll('.payment-method-card').forEach(card => {
            card.classList.remove('selected');
        });
        
        // Sélectionner la carte cliquée
        document.querySelector(`#${method}`).closest('.payment-method-card').classList.add('selected');
        
        // Cocher le radio button
        document.getElementById(method).checked = true;
        
        // Afficher/masquer les détails de carte
        const cardDetails = document.getElementById('cardDetails');
        if (method === 'carte_bancaire') {
            cardDetails.style.display = 'block';
            document.getElementById('card_number').required = true;
            document.getElementById('expiry_date').required = true;
            document.getElementById('cvv').required = true;
        } else {
            cardDetails.style.display = 'none';
            document.getElementById('card_number').required = false;
            document.getElementById('expiry_date').required = false;
            document.getElementById('cvv').required = false;
        }
    }
    
    // Formatage du numéro de carte
    document.getElementById('card_number').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\s/g, '').replace(/[^0-9]/gi, '');
        let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
        if (formattedValue.length > 19) formattedValue = formattedValue.substr(0, 19);
        e.target.value = formattedValue;
    });
    
    // Formatage de la date d'expiration
    document.getElementById('expiry_date').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length >= 2) {
            value = value.substring(0, 2) + '/' + value.substring(2, 4);
        }
        e.target.value = value;
    });
    
    // Formatage du CVV
    document.getElementById('cvv').addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
    });
    
    // Validation du formulaire
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        const selectedMethod = document.querySelector('input[name="payment_method"]:checked');
        if (!selectedMethod) {
            e.preventDefault();
            alert('Veuillez sélectionner une méthode de paiement.');
            return;
        }
        
        if (selectedMethod.value === 'carte_bancaire') {
            const cardNumber = document.getElementById('card_number').value.replace(/\s/g, '');
            const expiryDate = document.getElementById('expiry_date').value;
            const cvv = document.getElementById('cvv').value;
            
            if (cardNumber.length !== 16) {
                e.preventDefault();
                alert('Le numéro de carte doit contenir 16 chiffres.');
                return;
            }
            
            if (expiryDate.length !== 5) {
                e.preventDefault();
                alert('Veuillez entrer une date d\'expiration valide (MM/AA).');
                return;
            }
            
            if (cvv.length !== 3) {
                e.preventDefault();
                alert('Le CVV doit contenir 3 chiffres.');
                return;
            }
        }
        
        // Désactiver le bouton pour éviter les double-clics
        document.getElementById('payButton').disabled = true;
        document.getElementById('payButton').innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Traitement...';
    });
</script>
@endpush
@endsection
