@extends('admin.layouts.app')

@section('title', 'Ajouter une Catégorie')
@section('page-title', 'Ajouter une Catégorie')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-plus me-2"></i>
                    Nouvelle catégorie
                </h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom de la catégorie <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}" 
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="parent_id" class="form-label">Catégorie parente</label>
                        <select class="form-select @error('parent_id') is-invalid @enderror" 
                                id="parent_id" 
                                name="parent_id">
                            <option value="">Aucune (catégorie principale)</option>
                            @foreach($parentCategories as $parentCategory)
                                <option value="{{ $parentCategory->category_id }}" 
                                        {{ old('parent_id') == $parentCategory->category_id ? 'selected' : '' }}>
                                    {{ $parentCategory->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('parent_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Laissez vide pour créer une catégorie principale, ou sélectionnez une catégorie existante pour créer une sous-catégorie.
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Retour
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Créer la catégorie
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
                    Informations
                </h6>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    <i class="fas fa-lightbulb me-2"></i>
                    <strong>Conseil :</strong> Organisez vos produits en catégories et sous-catégories pour une meilleure navigation.
                </p>
                
                <hr>
                
                <h6>Types de catégories :</h6>
                <ul class="list-unstyled">
                    <li><i class="fas fa-folder me-2 text-primary"></i><strong>Catégorie principale :</strong> Sans catégorie parente</li>
                    <li><i class="fas fa-folder-open me-2 text-info"></i><strong>Sous-catégorie :</strong> Avec une catégorie parente</li>
                </ul>
                
                <hr>
                
                <h6>Exemples :</h6>
                <ul class="list-unstyled small">
                    <li>• Électronique (catégorie principale)</li>
                    <li>&nbsp;&nbsp;• Smartphones (sous-catégorie)</li>
                    <li>&nbsp;&nbsp;• Ordinateurs (sous-catégorie)</li>
                    <li>• Maison & Jardin (catégorie principale)</li>
                    <li>&nbsp;&nbsp;• Électroménager (sous-catégorie)</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
