@extends('admin.layouts.app')

@section('title', 'Modifier la Catégorie')
@section('page-title', 'Modifier la Catégorie')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-edit me-2"></i>
                    Modifier la catégorie : {{ $category->name }}
                </h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nom de la catégorie <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $category->name) }}" 
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="parent_id" class="form-label">Catégorie parente</label>
                                <select class="form-select @error('parent_id') is-invalid @enderror" 
                                        id="parent_id" 
                                        name="parent_id">
                                    <option value="">Aucune (catégorie principale)</option>
                                    @foreach($parentCategories as $parentCategory)
                                        <option value="{{ $parentCategory->category_id }}" 
                                                {{ old('parent_id', $category->parent_id) == $parentCategory->category_id ? 'selected' : '' }}>
                                            {{ $parentCategory->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('parent_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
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
                    Informations de la catégorie
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>ID de la catégorie :</strong>
                    <span class="text-muted">#{{ $category->category_id }}</span>
                </div>
                
                <div class="mb-3">
                    <strong>Catégorie parente actuelle :</strong>
                    @if($category->parent)
                        <span class="badge bg-secondary">{{ $category->parent->name }}</span>
                    @else
                        <span class="text-muted">Aucune (catégorie principale)</span>
                    @endif
                </div>
                
                <div class="mb-3">
                    <strong>Sous-catégories :</strong>
                    @if($category->children->count() > 0)
                        <span class="badge bg-info">{{ $category->children->count() }}</span>
                    @else
                        <span class="text-muted">Aucune</span>
                    @endif
                </div>
                
                <div class="mb-3">
                    <strong>Produits :</strong>
                    @if($category->produits->count() > 0)
                        <span class="badge bg-success">{{ $category->produits->count() }}</span>
                    @else
                        <span class="text-muted">Aucun</span>
                    @endif
                </div>
                
                <hr>
                
                <div class="d-grid">
                    <a href="{{ route('admin.categories.show', $category) }}" class="btn btn-outline-info">
                        <i class="fas fa-eye me-2"></i>
                        Voir la catégorie
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Attention
                </h6>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Modification de la catégorie parente :</strong>
                    <p class="mb-0 mt-2">
                        Si vous changez la catégorie parente, cela peut affecter la hiérarchie des catégories. 
                        Assurez-vous que cette modification est nécessaire.
                    </p>
                </div>
                
                @if($category->children->count() > 0)
                <div class="alert alert-info">
                    <i class="fas fa-sitemap me-2"></i>
                    <strong>Sous-catégories :</strong>
                    <p class="mb-0 mt-2">
                        Cette catégorie a {{ $category->children->count() }} sous-catégorie(s). 
                        La modification n'affectera pas les sous-catégories existantes.
                    </p>
                </div>
                @endif
                
                @if($category->produits->count() > 0)
                <div class="alert alert-success">
                    <i class="fas fa-box me-2"></i>
                    <strong>Produits :</strong>
                    <p class="mb-0 mt-2">
                        Cette catégorie contient {{ $category->produits->count() }} produit(s). 
                        La modification n'affectera pas les produits existants.
                    </p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
