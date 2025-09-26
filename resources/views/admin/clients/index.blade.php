@extends('admin.layouts.app')

@section('title', 'Gestion des Clients')
@section('page-title', 'Gestion des Clients')

@section('content')
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-users me-2"></i>
            Liste des clients
        </h6>
    </div>
    <div class="card-body">
        @if($clients->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nom complet</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Commandes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clients as $client)
                            <tr>
                                <td>{{ $client->id_client }}</td>
                                <td>
                                    <div class="fw-bold">{{ $client->prenom }} {{ $client->nom }}</div>
                                </td>
                                <td>
                                    <a href="mailto:{{ $client->email }}" class="text-decoration-none">
                                        {{ $client->email }}
                                    </a>
                                </td>
                                <td>
                                    @if($client->telephone)
                                        <a href="tel:{{ $client->telephone }}" class="text-decoration-none">
                                            {{ $client->telephone }}
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $client->commandes_count }}</span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.clients.show', $client) }}" 
                                           class="btn btn-sm btn-outline-info" 
                                           title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-warning" 
                                                title="Désactiver"
                                                onclick="alert('Fonctionnalité de désactivation non implémentée dans la base de données')">
                                            <i class="fas fa-user-slash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $clients->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Aucun client trouvé</h5>
                <p class="text-muted">Les clients apparaîtront ici une fois qu'ils se seront inscrits.</p>
            </div>
        @endif
    </div>
</div>
@endsection
