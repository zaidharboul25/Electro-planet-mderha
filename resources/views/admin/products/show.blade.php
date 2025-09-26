@extends('admin.layouts.app')

@section('title', 'Détails du Produit')
@section('page-title', 'Détails du Produit')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>
            Modifier
        </a>
        <form method="POST" 
              action="{{ route('admin.products.destroy', $product) }}" 
              class="d-inline"
              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash me-2"></i>
                Supprimer
            </button>
        </form>
    </div>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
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
                    <i class="fas fa-box me-2"></i>
                    Informations du produit
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Image du produit</label>
                            <div class="text-center">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                         alt="{{ $product->nom }}" 
                                         class="img-fluid rounded" 
                                         style="max-width: 200px; max-height: 200px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded" 
                                         style="width: 200px; height: 200px; margin: 0 auto;">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nom du produit</label>
                                    <p class="form-control-plaintext">{{ $product->nom }}</p>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">ID du produit</label>
                                    <p class="form-control-plaintext">#{{ $product->id_produit }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <p class="form-control-plaintext">
                        {{ $product->description ?: 'Aucune description' }}
                    </p>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Prix</label>
                            <p class="form-control-plaintext">
                                <span class="h4 text-success">{{ number_format($product->prix, 2) }} MAD</span>
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Stock</label>
                            <p class="form-control-plaintext">
                                @if($product->stock < 10)
                                    <span class="badge bg-danger fs-6">{{ $product->stock }}</span>
                                    <small class="text-danger d-block">Stock faible</small>
                                @elseif($product->stock < 50)
                                    <span class="badge bg-warning fs-6">{{ $product->stock }}</span>
                                    <small class="text-warning d-block">Stock moyen</small>
                                @else
                                    <span class="badge bg-success fs-6">{{ $product->stock }}</span>
                                    <small class="text-success d-block">Stock suffisant</small>
                                @endif
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Catégorie</label>
                            <p class="form-control-plaintext">
                                @if($product->category)
                                    <span class="badge bg-primary fs-6">{{ $product->category->name }}</span>
                                @else
                                    <span class="text-muted">Aucune catégorie</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
                        <i class="fas fa-box fa-2x"></i>
                    </div>
                </div>
                
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h5 class="text-primary mb-0">{{ $product->stock }}</h5>
                            <small class="text-muted">En stock</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h5 class="text-success mb-0">{{ number_format($product->prix, 2) }} MAD</h5>
                        <small class="text-muted">Prix unitaire</small>
                    </div>
                </div>
                
                <hr>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>
                        Modifier le produit
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-list me-2"></i>
                        Voir tous les produits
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
                        Ajouter au stock
                    </button>
                    <button class="btn btn-outline-info" onclick="alert('Fonctionnalité à implémenter')">
                        <i class="fas fa-chart-line me-2"></i>
                        Voir les ventes
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
