@extends('app')

@section('title', $category->name . ' - Resep Masakan')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="display-5 fw-bold mb-2">
            <i class="fas fa-tag"></i> {{ $category->name }}
        </h1>
        <p class="lead mb-0">{{ $category->recipes->count() }} resep ditemukan</p>
    </div>
</div>

<div class="container py-4">
    <!-- Recipe Grid -->
    <div class="row g-4">
        @forelse($category->recipes as $recipe)
            <div class="col-md-4">
                <div class="card recipe-card h-100">
                    @if($recipe->thumbnail)
                        <img src="{{ asset('storage/' . $recipe->thumbnail) }}" 
                             class="card-img-top" 
                             alt="{{ $recipe->title }}">
                    @else
                        <img src="https://via.placeholder.com/400x200?text=No+Image" 
                             class="card-img-top" 
                             alt="No image">
                    @endif
                    
                    <div class="card-body">
                        <span class="category-badge mb-2 d-inline-block">
                            {{ $recipe->category->name }}
                        </span>
                        <h5 class="card-title fw-bold">{{ $recipe->title }}</h5>
                        <p class="card-text text-muted small">
                            <i class="fas fa-user"></i> {{ $recipe->user->name }}
                        </p>
                        <p class="card-text text-muted small">
                            <i class="fas fa-clock"></i> {{ $recipe->created_at->diffForHumans() }}
                        </p>
                        <a href="{{ route('recipes.show', $recipe->slug) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i> Lihat Resep
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle"></i> Belum ada resep dalam kategori ini.
                </div>
            </div>
        @endforelse
    </div>

    <!-- Back Button -->
    <div class="mt-4">
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Kategori
        </a>
    </div>
</div>
@endsection
