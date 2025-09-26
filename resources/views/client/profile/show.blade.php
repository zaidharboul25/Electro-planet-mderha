@extends('layouts.client')

@section('title', 'Mon Profil')

@section('content')
<div class="container my-5">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('client.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Mon Profil</li>
                </ol>
            </nav>
            
            <h1 class="display-5 fw-bold">
                <i class="fas fa-user me-3"></i>Mon Profil
            </h1>
            <p class="lead">Gérez vos informations personnelles</p>
        </div>
    </div>

    <div class="row">
        <!-- Informations du profil -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-user-circle me-2"></i>Informations personnelles
                    </h5>
                    <a href="{{ route('client.profile.edit') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-edit me-2"></i>Modifier
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nom</label>
                                <p class="form-control-plaintext">{{ $client->nom }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Prénom</label>
                                <p class="form-control-plaintext">{{ $client->prenom }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <p class="form-control-plaintext">{{ $client->email }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Téléphone</label>
                                <p class="form-control-plaintext">{{ $client->telephone ?: 'Non renseigné' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Adresse</label>
                                <p class="form-control-plaintext">{{ $client->adresse ?: 'Non renseignée' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Membre depuis</label>
                                <p class="form-control-plaintext">{{ $client->created_at ? $client->created_at->format('d/m/Y') : 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques du compte -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Statistiques du compte
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <div class="border rounded p-3">
                                <i class="fas fa-shopping-bag text-primary fa-2x mb-2"></i>
                                <h4 class="text-primary">{{ $client->commandes->count() }}</h4>
                                <p class="text-muted mb-0">Commandes totales</p>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="border rounded p-3">
                                <i class="fas fa-money-bill-wave text-success fa-2x mb-2"></i>
                                <h4 class="text-success">{{ number_format($client->commandes->where('statut', '!=', 'cancelled')->sum('grand_total'), 2) }} MAD</h4>
                                <p class="text-muted mb-0">Total dépensé</p>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="border rounded p-3">
                                <i class="fas fa-calendar text-info fa-2x mb-2"></i>
                                <h4 class="text-info">{{ $client->created_at ? $client->created_at->diffInDays(now()) : 0 }}</h4>
                                <p class="text-muted mb-0">Jours de fidélité</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions et informations -->
        <div class="col-lg-4">
            <!-- Actions rapides -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>Actions rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('client.profile.edit') }}" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i>Modifier mon profil
                        </a>
                        <a href="{{ route('orders.index') }}" class="btn btn-outline-info">
                            <i class="fas fa-list me-2"></i>Mes commandes
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-success">
                            <i class="fas fa-shopping-bag me-2"></i>Voir les produits
                        </a>
                        <a href="{{ route('client.dashboard') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-tachometer-alt me-2"></i>Mon Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sécurité -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-shield-alt me-2"></i>Sécurité
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Mot de passe</span>
                            <span class="badge bg-success">Sécurisé</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Email vérifié</span>
                            <span class="badge bg-success">Oui</span>
                        </div>
                    </div>
                    <div class="d-grid">
                        <a href="{{ route('client.profile.edit') }}" class="btn btn-outline-warning btn-sm">
                            <i class="fas fa-key me-2"></i>Changer le mot de passe
                        </a>
                    </div>
                </div>
            </div>

            <!-- Préférences -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-cog me-2"></i>Préférences
                    </h5>
                </div>
                <div class="card-body">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="notifications" checked>
                        <label class="form-check-label" for="notifications">
                            Notifications par email
                        </label>
                    </div>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="newsletter" checked>
                        <label class="form-check-label" for="newsletter">
                            Newsletter
                        </label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="sms">
                        <label class="form-check-label" for="sms">
                            Notifications SMS
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
