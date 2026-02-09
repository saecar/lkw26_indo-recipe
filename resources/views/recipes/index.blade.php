@extends('app')

@section('title', 'Semua Resep Masakan Indonesia')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="display-4 fw-bold mb-2">
            <i class="fas fa-book"></i> Semua Resep
        </h1>
        <p class="lead mb-0">Jelajahi berbagai resep masakan khas Indonesia</p>
    </div>
</div>

<div class="container py-4">
    <!-- Filter & Search -->
    <div class="row mb-4">
        <div class="col-md-8">
            <form action="{{ route('recipes.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" 
                       name="search" 
                       class="form-control" 
                       placeholder="Cari resep..." 
                       value="{{ request('search') }}">
                <select name="category" class="form-select" style="max-width: 200px;">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Cari
                </button>
            </form>
        </div>
        <div class="col-md-4 text-end">
            @auth
                <a href="{{ route('recipes.create') }}" class="btn btn-success">
                    <i class="fas fa-plus"></i> Tambah Resep
                </a>
            @endauth
        </div>
    </div>

    <!-- Recipe Grid -->
    <div class="row g-4">
        @forelse($recipes as $recipe)
            <div class="col-md-4">
                <div class="card recipe-card h-100">
                    @if($recipe->thumbnail)
                        <img src="{{ asset('storage/' . $recipe->thumbnail) }}" 
                             class="card-img-top" 
                             alt="{{ $recipe->title }}"
                             style="height: 200px; object-fit: cover;">
                    @else
                        <div style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-utensils fa-4x text-white"></i>
                        </div>
                    @endif
                    
                    <div class="card-body">
                        <span class="category-badge mb-2 d-inline-block">
                            {{ $recipe->category?->name ?? 'Tanpa Kategori' }}
                        </span>
                        <h5 class="card-title fw-bold">{{ $recipe->title }}</h5>
                        <p class="card-text text-muted small mb-2">
                            <i class="fas fa-user"></i> {{ $recipe->user?->name ?? 'Unknown' }}
                        </p>
                        <p class="card-text text-muted small mb-3">
                            <i class="fas fa-clock"></i> {{ $recipe->created_at ? $recipe->created_at->diffForHumans() : 'Baru saja' }}
                            <span class="ms-2">
                                <i class="fas fa-comment"></i> {{ $recipe->comments_count ?? 0 }} Komentar
                            </span>
                        </p>
                        
                        <div class="d-flex gap-2">
                            <a href="{{ route('recipes.show', $recipe->slug ?? $recipe->id) }}" class="btn btn-primary btn-sm flex-grow-1">
                                <i class="fas fa-eye"></i> Lihat Resep
                            </a>
                            @auth
                                @if(Auth::id() == $recipe->user_id)
                                    <a href="{{ route('recipes.edit', $recipe->slug ?? $recipe->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle"></i> Tidak ada resep yang ditemukan.
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($recipes->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $recipes->links() }}
        </div>
    @endif
</div>
@endsection
