@extends('app')

@section('title', 'Kategori Resep')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="display-4 fw-bold mb-2">
            <i class="fas fa-list"></i> Kategori Resep
        </h1>
        <p class="lead mb-0">Jelajahi resep berdasarkan kategori masakan</p>
    </div>
</div>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            @auth
                <a href="{{ route('categories.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Kategori Baru
                </a>
            @endauth
        </div>
    </div>

    <!-- Categories Grid -->
    <div class="row g-4">
        @forelse($categories as $category)
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            <i class="fas fa-tag text-primary"></i> {{ $category->name }}
                        </h5>
                        <p class="card-text text-muted">
                            <i class="fas fa-bookmark"></i> {{ $category->slug }}
                        </p>
                        <p class="card-text">
                            <span class="badge bg-success">
                                {{ $category->recipes_count ?? 0 }} Resep
                            </span>
                        </p>

                        <div class="d-flex gap-2 mt-3">
                            <a href="{{ route('categories.show', $category->slug) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i> Lihat Resep
                            </a>
                            @auth
                                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('categories.destroy', $category->id) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle"></i> Belum ada kategori yang tersedia.
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($categories->hasPages())
        <div class="mt-4">
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection
