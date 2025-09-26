@extends('admin.layouts.app')

@section('title', 'Détails de la Catégorie')
@section('page-title', 'Détails de la Catégorie')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>
            Modifier
        </a>
        <form method="POST" 
              action="{{ route('admin.categories.destroy', $category) }}" 
              class="d-inline"
              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash me-2"></i>
                Supprimer
            </button>
        </form>
    </div>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>
        Retour à la liste
    </a>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-tags me-2"></i>
                    Informations de la catégorie
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nom de la catégorie</label>
                            <p class="form-control-plaintext">{{ $category->name }}</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">ID de la catégorie</label>
                            <p class="form-control-plaintext">#{{ $category->category_id }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Catégorie parente</label>
                    <p class="form-control-plaintext">
                        @if($category->parent)
                            <span class="badge bg-secondary">{{ $category->parent->name }}</span>
                        @else
                            <span class="text-muted">Catégorie principale</span>
                        @endif
                    </p>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Sous-catégories</label>
                            <p class="form-control-plaintext">
                                @if($category->children->count() > 0)
                                    <span class="badge bg-info">{{ $category->children->count() }}</span>
                                    <small class="text-muted">sous-catégorie(s)</small>
                                @else
                                    <span class="text-muted">Aucune sous-catégorie</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Produits</label>
                            <p class="form-control-plaintext">
                                @if($category->produits->count() > 0)
                                    <span class="badge bg-success">{{ $category->produits->count() }}</span>
                                    <small class="text-muted">produit(s)</small>
                                @else
                                    <span class="text-muted">Aucun produit</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        @if($category->children->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-sitemap me-2"></i>
                    Sous-catégories
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($category->children as $child)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <i class="fas fa-tag text-primary mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="card-title">{{ $child->name }}</h6>
                                    <p class="card-text text-muted">
                                        {{ $child->produits->count() }} produit(s)
                                    </p>
                                    <a href="{{ route('admin.categories.show', $child) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye me-1"></i>Voir
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
        
        @if($category->produits->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-box me-2"></i>
                    Produits de cette catégorie
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Nom</th>
                                <th>Prix</th>
                                <th>Stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($category->produits as $produit)
                                <tr>
                                    <td>{{ $produit->id_produit }}</td>
                                    <td>
                                        @if($produit->image)
                                            <img src="{{ asset('storage/' . $produit->image) }}" 
                                                 alt="{{ $produit->nom }}" 
                                                 class="img-thumbnail" 
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-bold">{{ $produit->nom }}</div>
                                        @if($produit->description)
                                            <small class="text-muted">{{ Str::limit($produit->description, 30) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="fw-bold text-success">{{ number_format($produit->prix, 2) }} MAD</span>
                                    </td>
                                    <td>
                                        @if($produit->stock < 10)
                                            <span class="badge bg-danger">{{ $produit->stock }}</span>
                                        @elseif($produit->stock < 50)
                                            <span class="badge bg-warning">{{ $produit->stock }}</span>
                                        @else
                                            <span class="badge bg-success">{{ $produit->stock }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.products.show', $produit) }}" 
                                           class="btn btn-sm btn-outline-info" 
                                           title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-bar me-2"></i>
                    Statistiques
                </h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-tags fa-2x"></i>
                    </div>
                </div>
                
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h5 class="text-primary mb-0">{{ $category->children->count() }}</h5>
                            <small class="text-muted">Sous-catégories</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h5 class="text-success mb-0">{{ $category->produits->count() }}</h5>
                        <small class="text-muted">Produits</small>
                    </div>
                </div>
                
                <hr>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>
                        Modifier la catégorie
                    </a>
                    <a href="{{ route('admin.products.create') }}?categorie={{ $category->category_id }}" class="btn btn-outline-primary">
                        <i class="fas fa-plus me-2"></i>
                        Ajouter un produit
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-list me-2"></i>
                        Voir toutes les catégories
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-info-circle me-2"></i>
                    Actions rapides
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary" onclick="alert('Fonctionnalité à implémenter')">
                        <i class="fas fa-plus me-2"></i>
                        Ajouter une sous-catégorie
                    </button>
                    <button class="btn btn-outline-info" onclick="alert('Fonctionnalité à implémenter')">
                        <i class="fas fa-chart-line me-2"></i>
                        Voir les statistiques
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
