@extends('admin.layouts.app')

@section('title', 'Modifier le Produit')
@section('page-title', 'Modifier le Produit')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-edit me-2"></i>
                    Modifier le produit : {{ $product->nom }}
                </h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom du produit <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('nom') is-invalid @enderror" 
                                       id="nom" 
                                       name="nom" 
                                       value="{{ old('nom', $product->nom) }}" 
                                       required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="categorie" class="form-label">Catégorie</label>
                                <select class="form-select @error('categorie') is-invalid @enderror" 
                                        id="categorie" 
                                        name="categorie">
                                    <option value="">Sélectionner une catégorie</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->category_id }}" 
                                                {{ old('categorie', $product->categorie) == $category->category_id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('categorie')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="4">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Image du produit</label>
                        @if($product->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     alt="{{ $product->nom }}" 
                                     class="img-thumbnail" 
                                     style="max-width: 200px; max-height: 200px;">
                                <div class="form-text">Image actuelle</div>
                            </div>
                        @endif
                        <input type="file" 
                               class="form-control @error('image') is-invalid @enderror" 
                               id="image" 
                               name="image" 
                               accept="image/*">
                        <div class="form-text">Formats acceptés : JPEG, PNG, JPG, GIF (max 2MB). Laissez vide pour conserver l'image actuelle.</div>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="prix" class="form-label">Prix (MAD) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" 
                                           class="form-control @error('prix') is-invalid @enderror" 
                                           id="prix" 
                                           name="prix" 
                                           value="{{ old('prix', $product->prix) }}" 
                                           step="0.01" 
                                           min="0" 
                                           required>
                                    <span class="input-group-text">MAD</span>
                                </div>
                                @error('prix')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="stock" class="form-label">Stock <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control @error('stock') is-invalid @enderror" 
                                       id="stock" 
                                       name="stock" 
                                       value="{{ old('stock', $product->stock) }}" 
                                       min="0" 
                                       required>
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Retour
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-info-circle me-2"></i>
                    Informations du produit
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>ID du produit :</strong>
                    <span class="text-muted">#{{ $product->id_produit }}</span>
                </div>
                
                <div class="mb-3">
                    <strong>Catégorie actuelle :</strong>
                    @if($product->category)
                        <span class="badge bg-primary">{{ $product->category->name }}</span>
                    @else
                        <span class="text-muted">Aucune catégorie</span>
                    @endif
                </div>
                
                <div class="mb-3">
                    <strong>Prix actuel :</strong>
                    <span class="fw-bold text-success">{{ number_format($product->prix, 2) }} MAD</span>
                </div>
                
                <div class="mb-3">
                    <strong>Stock actuel :</strong>
                    @if($product->stock < 10)
                        <span class="badge bg-danger">{{ $product->stock }}</span>
                    @elseif($product->stock < 50)
                        <span class="badge bg-warning">{{ $product->stock }}</span>
                    @else
                        <span class="badge bg-success">{{ $product->stock }}</span>
                    @endif
                </div>
                
                <hr>
                
                <div class="d-grid">
                    <a href="{{ route('admin.products.show', $product) }}" class="btn btn-outline-info">
                        <i class="fas fa-eye me-2"></i>
                        Voir le produit
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
