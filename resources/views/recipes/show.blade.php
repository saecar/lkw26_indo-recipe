@extends('app')

@section('title', $recipe->title)

@section('content')
<!-- Recipe Header -->
<div class="page-header">
    <div class="container">
        <span class="category-badge mb-2 d-inline-block">{{ $recipe->category?->name }}</span>
        <h1 class="display-4 fw-bold mb-3">{{ $recipe->title }}</h1>
        <div class="d-flex align-items-center text-white-50">
            <span class="me-4">
                <i class="fas fa-user"></i> {{ $recipe->user?->name }}
            </span>
            <span class="me-4">
                <i class="fas fa-clock"></i> {{ $recipe->created_at?->format('d M Y') }}
            </span>
            <span>
                <i class="fas fa-comment"></i> {{ $recipe->comments?->count() }} Komentar
            </span>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Recipe Image -->
            @if($recipe->thumbnail)
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $recipe->thumbnail) }}" 
                         alt="{{ $recipe->title }}" 
                         class="img-fluid rounded shadow" 
                         style="width: 100%; max-height: 500px; object-fit: cover;">
                </div>
            @endif

            <!-- Action Buttons (if owner) -->
            @auth
                @if(Auth::id() == $recipe->user_id)
                    <div class="mb-4">
                        <a href="{{ route('recipes.edit', $recipe->slug ?? $recipe->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Resep
                        </a>
                        <form action="{{ route('recipes.destroy', $recipe->slug ?? $recipe->id) }}" 
                              method="POST" 
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus resep ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Hapus Resep
                            </button>
                        </form>
                    </div>
                @endif
            @endauth

            <!-- Ingredients Section -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-list-ul"></i> Bahan-Bahan</h4>
                </div>
                <div class="card-body">
                    <div class="ingredients-list">
                        {!! nl2br(e($recipe->ingredients)) !!}
                    </div>
                </div>
            </div>

            <!-- Method/Steps Section -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="fas fa-clipboard-list"></i> Cara Membuat</h4>
                </div>
                <div class="card-body">
                    <div class="method-steps">
                        {!! nl2br(e($recipe->method)) !!}
                    </div>
                </div>
            </div>

            <!-- Tips Section -->
            @if($recipe->tips)
                <div class="card mb-4">
                    <div class="card-header bg-warning">
                        <h4 class="mb-0"><i class="fas fa-lightbulb"></i> Tips & Trik</h4>
                    </div>
                    <div class="card-body">
                        <div class="tips-content">
                            {!! nl2br(e($recipe->tips)) !!}
                        </div>
                    </div>
                </div>
            @endif

            <!-- Comments Section -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-comments"></i> Komentar ({{ $recipe->comments ? $recipe->comments->count() : 0 }})
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Comment Form (Only for logged in users) -->
                    @auth
                        <form action="{{ route('recipes.comments.store', $recipe->id) }}" method="POST" class="mb-4">
                            @csrf
                            <div class="mb-3">
                                <label for="comment" class="form-label fw-bold">Tulis Komentar</label>
                                <textarea class="form-control @error('comment') is-invalid @enderror" 
                                          id="comment" 
                                          name="comment" 
                                          rows="3" 
                                          placeholder="Bagikan pendapat Anda tentang resep ini..."
                                          required>{{ old('comment') }}</textarea>
                                @error('comment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Kirim Komentar
                            </button>
                        </form>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            <a href="{{ route('login') }}" class="alert-link">Login</a> untuk memberikan komentar
                        </div>
                    @endauth

                    <!-- Comments List -->
                    <hr>
                    @forelse($recipe->comments()->get() as $comment)
                        <div class="comment-item mb-3 pb-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        <i class="fas fa-user-circle text-primary"></i> 
                                        <strong>{{ $comment->user->name }}</strong>
                                    </h6>
                                    <p class="text-muted small mb-2">
                                        <i class="fas fa-clock"></i> {{ $comment->created_at->diffForHumans() }}
                                    </p>
                                    <p class="mb-0">{{ $comment->comment }}</p>
                                </div>
                                @auth
                                    @if(Auth::id() == $comment->user_id)
                                        <form action="{{ route('comments.destroy', $comment->id) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Yakin ingin menghapus komentar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Author Card -->
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-user"></i> Pembuat Resep</h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-user-circle fa-5x text-primary"></i>
                    </div>
                    <h5 class="fw-bold">{{ $recipe->user->name }}</h5>
                    <p class="text-muted">Member sejak {{ $recipe->user->created_at->format('M Y') }}</p>
                </div>
            </div>

            <!-- Related Recipes -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-bookmark"></i> Resep Terkait</h5>
                </div>
                <div class="card-body p-0">
                    @php
                        $relatedRecipes = \App\Models\Recipe::where('category_id', $recipe->category_id)
                            ->where('id', '!=', $recipe->id)
                            ->take(5)
                            ->get();
                    @endphp
                    
                    @if($relatedRecipes->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($relatedRecipes as $related)
                                <a href="{{ route('recipes.show', $related->slug) }}" 
                                   class="list-group-item list-group-item-action">
                                    <div class="d-flex align-items-center">
                                        @if($related->thumbnail)
                                            <img src="{{ asset('storage/' . $related->thumbnail) }}" 
                                                 alt="{{ $related->title }}" 
                                                 class="me-3 rounded" 
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                        @else
                                            <div class="me-3 rounded bg-secondary d-flex align-items-center justify-content-center" 
                                                 style="width: 60px; height: 60px;">
                                                <i class="fas fa-utensils text-white"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <h6 class="mb-1">{{ Str::limit($related->title, 40) }}</h6>
                                            <small class="text-muted">{{ $related->category->name }}</small>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center p-3">Tidak ada resep terkait</p>
                    @endif
                </div>
            </div>

            <!-- Share Buttons -->
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-share-alt"></i> Bagikan Resep</h5>
                </div>
                <div class="card-body text-center">
                    <div class="d-grid gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('recipes.show', $recipe->slug)) }}" 
                           target="_blank" 
                           class="btn btn-primary">
                            <i class="fab fa-facebook"></i> Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('recipes.show', $recipe->slug)) }}&text={{ urlencode($recipe->title) }}" 
                           target="_blank" 
                           class="btn btn-info text-white">
                            <i class="fab fa-twitter"></i> Twitter
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($recipe->title . ' - ' . route('recipes.show', $recipe->slug)) }}" 
                           target="_blank" 
                           class="btn btn-success">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .ingredients-list,
    .method-steps,
    .tips-content {
        line-height: 1.8;
        font-size: 1.05rem;
    }
    
    .comment-item:last-child {
        border-bottom: none !important;
    }
</style>
@endpush
@endsection
