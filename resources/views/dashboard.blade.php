@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="display-6 fw-bold">
                    <i class="fas fa-tachometer-alt text-primary me-3"></i>Dashboard
                </h1>
                <div class="text-muted">
                    <i class="fas fa-calendar me-2"></i>{{ now()->format('d/m/Y') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Welcome Message -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Bienvenue {{ $client->prenom }} {{ $client->nom }} !</strong> 
                Vous êtes maintenant connecté à votre espace personnel.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    </div>

    <!-- User Info Cards -->
    <div class="row mb-5">
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-user text-primary mb-3" style="font-size: 3rem;"></i>
                    <h5 class="card-title">Informations Personnelles</h5>
                    <p class="card-text">
                        <strong>Nom :</strong> {{ $client->nom }}<br>
                        <strong>Prénom :</strong> {{ $client->prenom }}<br>
                        <strong>Email :</strong> {{ $client->email }}
                    </p>
                    <button class="btn btn-outline-primary">
                        <i class="fas fa-edit me-2"></i>Modifier
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-phone text-primary mb-3" style="font-size: 3rem;"></i>
                    <h5 class="card-title">Contact</h5>
                    <p class="card-text">
                        @if($client->telephone)
                            <strong>Téléphone :</strong> {{ $client->telephone }}<br>
                        @endif
                        @if($client->adresse)
                            <strong>Adresse :</strong><br>
                            <small>{{ $client->adresse }}</small>
                        @endif
                    </p>
                    <button class="btn btn-outline-primary">
                        <i class="fas fa-edit me-2"></i>Modifier
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-shopping-cart text-primary mb-3" style="font-size: 3rem;"></i>
                    <h5 class="card-title">Commandes</h5>
                    <p class="card-text">
                        <strong>Commandes en cours :</strong> 0<br>
                        <strong>Commandes terminées :</strong> 0<br>
                        <strong>Total dépensé :</strong> 0 MAD
                    </p>
                    <button class="btn btn-outline-primary">
                        <i class="fas fa-eye me-2"></i>Voir l'historique
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-5">
        <div class="col-12">
            <h3 class="fw-bold mb-4">
                <i class="fas fa-bolt text-warning me-2"></i>Actions Rapides
            </h3>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-shopping-bag text-success mb-3" style="font-size: 2.5rem;"></i>
                    <h6 class="card-title">Continuer mes achats</h6>
                    <a href="{{ route('home') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-arrow-right me-1"></i>Voir les produits
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-box text-info mb-3" style="font-size: 2.5rem;"></i>
                    <h6 class="card-title">Mes commandes</h6>
                    <button class="btn btn-info btn-sm">
                        <i class="fas fa-list me-1"></i>Voir mes commandes
                    </button>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-cog text-secondary mb-3" style="font-size: 2.5rem;"></i>
                    <h6 class="card-title">Paramètres</h6>
                    <button class="btn btn-secondary btn-sm">
                        <i class="fas fa-edit me-1"></i>Modifier profil
                    </button>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-question-circle text-warning mb-3" style="font-size: 2.5rem;"></i>
                    <h6 class="card-title">Aide</h6>
                    <button class="btn btn-warning btn-sm">
                        <i class="fas fa-headset me-1"></i>Support client
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-history text-primary me-2"></i>Activité Récente
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center py-4">
                        <i class="fas fa-inbox text-muted mb-3" style="font-size: 3rem;"></i>
                        <h6 class="text-muted">Aucune activité récente</h6>
                        <p class="text-muted">Vos commandes et actions apparaîtront ici.</p>
                        <a href="{{ route('home') }}" class="btn btn-primary">
                            <i class="fas fa-shopping-bag me-2"></i>Commencer mes achats
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
