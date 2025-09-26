@extends('layouts.client')

@section('title', 'Nos Produits')

@section('content')
<div class="container my-5">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-5 fw-bold">Nos Produits</h1>
            <p class="lead">Découvrez notre sélection de produits technologiques</p>
        </div>
    </div>

    <!-- Filtres et recherche -->
    <div class="row mb-4">
        <div class="col-md-8">
            <form method="GET" action="{{ route('products.index') }}" class="d-flex">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Rechercher un produit..." class="form-control me-2">
                <select name="category" class="form-select me-2" style="max-width: 200px;">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->category_id }}" 
                                {{ request('category') == $category->category_id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
        <div class="col-md-4">
            <form method="GET" action="{{ route('products.index') }}" class="d-flex">
                <input type="hidden" name="search" value="{{ request('search') }}">
                <input type="hidden" name="category" value="{{ request('category') }}">
                <select name="sort" class="form-select me-2">
                    <option value="nom" {{ request('sort') == 'nom' ? 'selected' : '' }}>Nom</option>
                    <option value="prix" {{ request('sort') == 'prix' ? 'selected' : '' }}>Prix</option>
                </select>
                <select name="direction" class="form-select">
                    <option value="asc" {{ request('direction') == 'asc' ? 'selected' : '' }}>Croissant</option>
                    <option value="desc" {{ request('direction') == 'desc' ? 'selected' : '' }}>Décroissant</option>
                </select>
            </form>
        </div>
    </div>

    <!-- Résultats de recherche -->
    @if(request('search') || request('category'))
        <div class="row mb-3">
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    {{ $produits->total() }} produit(s) trouvé(s)
                    @if(request('search'))
                        pour "{{ request('search') }}"
                    @endif
                    @if(request('category'))
                        dans la catégorie "{{ $categories->where('category_id', request('category'))->first()->name ?? '' }}"
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Liste des produits -->
    @if($produits->count() > 0)
        <div class="row">
            @foreach($produits as $produit)
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card product-card h-100 shadow-sm">
                        <div class="card-img-top" style="height: 200px; overflow: hidden;">
                            @if($produit->image)
                                <img src="{{ asset('storage/' . $produit->image) }}" 
                                     alt="{{ $produit->nom }}" 
                                     class="img-fluid w-100 h-100" 
                                     style="object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center h-100">
                                    <i class="fas fa-mobile-alt text-muted" style="font-size: 4rem;"></i>
                                </div>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $produit->nom }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($produit->description, 100) }}</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h4 text-primary mb-0">{{ number_format($produit->prix, 2) }} MAD</span>
                                    @if($produit->category)
                                        <span class="badge bg-secondary">{{ $produit->category->name }}</span>
                                    @endif
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="fas fa-box me-1"></i>Stock: {{ $produit->stock }}
                                    </small>
                                </div>
                                <div class="mt-3">
                                    <a href="{{ route('products.show', $produit->id_produit) }}" class="btn btn-primary w-100">
                                        <i class="fas fa-eye me-2"></i>Voir détails
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="row">
            <div class="col-12">
                {{ $produits->appends(request()->query())->links() }}
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12 text-center">
                <div class="card">
                    <div class="card-body py-5">
                        <i class="fas fa-search text-muted mb-3" style="font-size: 4rem;"></i>
                        <h4>Aucun produit trouvé</h4>
                        <p class="text-muted">Essayez de modifier vos critères de recherche.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-primary">
                            Voir tous les produits
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
    // Auto-submit du formulaire de tri
    document.querySelector('select[name="sort"]').addEventListener('change', function() {
        this.form.submit();
    });
    document.querySelector('select[name="direction"]').addEventListener('change', function() {
        this.form.submit();
    });
</script>
@endpush
@endsection
