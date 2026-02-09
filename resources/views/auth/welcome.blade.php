@extends('app')

@section('title', 'Beranda - Resep Masakan Indonesia')

@section('content')
<!-- Hero Section -->
<div class="hero-section" style="background: linear-gradient(135deg, rgba(230, 57, 70, 0.95), rgba(214, 40, 57, 0.95)), url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1200'); background-size: cover; background-position: center; padding: 100px 0;">
    <div class="container text-center text-white">
        <h1 class="display-3 fw-bold mb-4">Selamat Datang di Resep Masakan Indonesia</h1>
        <p class="lead mb-4">Temukan dan bagikan resep masakan khas Indonesia yang lezat</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('recipes.index') }}" class="btn btn-light btn-lg px-5">
                <i class="fas fa-book"></i> Jelajahi Resep
            </a>
            @auth
                <a href="{{ route('recipes.create') }}" class="btn btn-outline-light btn-lg px-5">
                    <i class="fas fa-plus"></i> Tambah Resep
                </a>
            @else
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-5">
                    <i class="fas fa-user-plus"></i> Daftar Gratis
                </a>
            @endauth
        </div>
    </div>
</div>
 
<!-- Featured Categories -->
<div class="container py-5">
    <h2 class="text-center fw-bold mb-5">Kategori Populer</h2>
    <div class="row g-4">
        @foreach($categories->take(6) as $category)
            <div class="col-md-4">
                <a href="{{ route('categories.show', $category->slug) }}" class="text-decoration-none">
                    <div class="card text-center h-100 category-card" style="transition: all 0.3s;">
                        <div class="card-body py-5">
                            <i class="fas fa-utensils fa-3x text-primary mb-3"></i>
                            <h4 class="fw-bold">{{ $category->name }}</h4>
                            <p class="text-muted mb-0">{{ $category->recipes_count ?? 0 }} Resep</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a href="{{ route('categories.index') }}" class="btn btn-outline-primary">
            Lihat Semua Kategori <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>

<!-- Latest Recipes -->
<div class="bg-light py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Resep Terbaru</h2>
        <div class="row g-4">
            @foreach($latestRecipes as $recipe)
                <div class="col-md-4">
                    <div class="card recipe-card h-100">
                        @if($recipe->thumbnail)
                            <img src="{{ asset('storage/' . $recipe->thumbnail) }}" 
                                 class="card-img-top" 
                                 alt="{{ $recipe->title }}"
                                 style="height: 250px; object-fit: cover;">
                        @else
                            <div style="height: 250px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-utensils fa-4x text-white"></i>
                            </div>
                        @endif
                        
                        <div class="card-body">
                            <span class="category-badge mb-2 d-inline-block">
                                {{ $recipe->category?->name }}
                            </span>
                            <h5 class="card-title fw-bold">{{ $recipe->title }}</h5>
                            <p class="card-text text-muted small">
                                <i class="fas fa-user"></i> {{ $recipe->user?->name }}
                            </p>
                            <p class="card-text text-muted small">
                                <i class="fas fa-clock"></i> {{ $recipe->created_at?->diffForHumans() }}
                            </p>
                            <a href="{{ route('recipes.show', $recipe->slug ?? $recipe->id) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> Lihat Resep
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('recipes.index') }}" class="btn btn-primary btn-lg">
                Lihat Semua Resep <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="container py-5">
    <h2 class="text-center fw-bold mb-5">Mengapa Bergabung dengan Kami?</h2>
    <div class="row g-4">
        <div class="col-md-4 text-center">
            <div class="p-4">
                <i class="fas fa-book-open fa-4x text-primary mb-3"></i>
                <h4 class="fw-bold">Ribuan Resep</h4>
                <p class="text-muted">Akses ribuan resep masakan Indonesia yang autentik dan lezat</p>
            </div>
        </div>
        <div class="col-md-4 text-center">
            <div class="p-4">
                <i class="fas fa-users fa-4x text-success mb-3"></i>
                <h4 class="fw-bold">Komunitas Aktif</h4>
                <p class="text-muted">Bergabung dengan komunitas pecinta masakan Indonesia</p>
            </div>
        </div>
        <div class="col-md-4 text-center">
            <div class="p-4">
                <i class="fas fa-share-alt fa-4x text-warning mb-3"></i>
                <h4 class="fw-bold">Bagikan Resep</h4>
                <p class="text-muted">Bagikan resep favorit Anda dengan mudah</p>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
@guest
    <div class="cta-section" style="background: linear-gradient(135deg, #e63946, #d62839); padding: 80px 0;">
        <div class="container text-center text-white">
            <h2 class="display-5 fw-bold mb-4">Siap Memulai Petualangan Kuliner?</h2>
            <p class="lead mb-4">Daftar sekarang dan mulai berbagi resep masakan Indonesia favorit Anda!</p>
            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5">
                <i class="fas fa-user-plus"></i> Daftar Sekarang - Gratis!
            </a>
        </div>
    </div>
@endguest

@push('styles')
<style>
    .category-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }
    
    .hero-section {
        position: relative;
    }
</style>
@endpush
@endsection
