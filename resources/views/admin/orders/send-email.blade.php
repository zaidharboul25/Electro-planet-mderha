@extends('admin.layouts.app')

@section('title', 'Envoyer un email - Commande #' . $order->order_number)
@section('page-title', 'Envoyer un email')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>
        Retour à la commande
    </a>
</div>
@endsection

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Commande :</strong> {{ $order->order_number }} - 
            <strong>Client :</strong> {{ $order->client->prenom }} {{ $order->client->nom }} 
            ({{ $order->client->email }})
        </div>
    </div>
</div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-edit me-2"></i>Composer l'email
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.send-email', $order) }}" method="POST">
                        @csrf
                        
                        <!-- Type d'email -->
                        <div class="mb-3">
                            <label for="email_type" class="form-label">Type d'email</label>
                            <select class="form-select @error('email_type') is-invalid @enderror" id="email_type" name="email_type" required>
                                <option value="">Sélectionner un type</option>
                                <option value="confirmation">Confirmation de commande</option>
                                <option value="shipped">Commande expédiée</option>
                                <option value="delivered">Commande livrée</option>
                                <option value="custom">Message personnalisé</option>
                            </select>
                            @error('email_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Destinataire (lecture seule) -->
                        <div class="mb-3">
                            <label class="form-label">Destinataire</label>
                            <div class="form-control-plaintext">
                                <i class="fas fa-user me-2"></i>
                                {{ $order->client->prenom }} {{ $order->client->nom }} 
                                <small class="text-muted">({{ $order->client->email }})</small>
                            </div>
                        </div>

                        <!-- Sujet -->
                        <div class="mb-3">
                            <label for="subject" class="form-label">Sujet</label>
                            <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                                   id="subject" name="subject" value="{{ old('subject') }}" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Message -->
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control @error('message') is-invalid @enderror" 
                                      id="message" name="message" rows="10" required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <strong>Variables disponibles :</strong><br>
                                <code>{{ $order->client->prenom }}</code> - Prénom du client<br>
                                <code>{{ $order->client->nom }}</code> - Nom du client<br>
                                <code>{{ $order->order_number }}</code> - Numéro de commande<br>
                                <code>{{ number_format($order->grand_total, 2) }} MAD</code> - Montant total
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Envoyer l'email
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Panneau latéral -->
        <div class="col-lg-4">
            <!-- Templates prédéfinis -->
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-template me-2"></i>Templates prédéfinis
                    </h6>
                </div>
                <div class="card-body">
                    @foreach($emailTemplates as $type => $template)
                        <div class="mb-3">
                            <button type="button" class="btn btn-outline-primary btn-sm w-100 template-btn" 
                                    data-type="{{ $type }}" 
                                    data-subject="{{ $template['subject'] }}" 
                                    data-message="{{ $template['message'] }}">
                                <i class="fas fa-file-alt me-2"></i>
                                {{ ucfirst(str_replace('_', ' ', $type)) }}
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Informations de la commande -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informations de la commande
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <strong>Numéro :</strong> {{ $order->order_number }}
                    </div>
                    <div class="mb-2">
                        <strong>Date :</strong> {{ $order->placed_at->format('d/m/Y à H:i') }}
                    </div>
                    <div class="mb-2">
                        <strong>Statut :</strong> 
                        <span class="badge bg-{{ $order->statut === 'pending' ? 'warning' : ($order->statut === 'processing' ? 'info' : 'success') }}">
                            {{ ucfirst($order->statut) }}
                        </span>
                    </div>
                    <div class="mb-2">
                        <strong>Total :</strong> {{ number_format($order->grand_total, 2) }} MAD
                    </div>
                    <div>
                        <strong>Articles :</strong> {{ $order->lignesCommande->count() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Gestion des templates prédéfinis
    document.querySelectorAll('.template-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const type = this.dataset.type;
            const subject = this.dataset.subject;
            const message = this.dataset.message;
            
            // Remplir les champs
            document.getElementById('email_type').value = type;
            document.getElementById('subject').value = subject;
            document.getElementById('message').value = message.replace(/\\n/g, '\n');
            
            // Mettre à jour l'état visuel
            document.querySelectorAll('.template-btn').forEach(b => b.classList.remove('btn-primary', 'btn-outline-primary'));
            this.classList.add('btn-primary');
        });
    });
    
    // Gestion du changement de type d'email
    document.getElementById('email_type').addEventListener('change', function() {
        const type = this.value;
        const templateBtn = document.querySelector(`[data-type="${type}"]`);
        
        if (templateBtn) {
            templateBtn.click();
        }
    });
</script>
