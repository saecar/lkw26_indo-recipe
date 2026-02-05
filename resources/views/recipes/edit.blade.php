@extends('app')

@section('title', 'Edit Resep: ' . $recipe->title)

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="display-5 fw-bold mb-0">
            <i class="fas fa-edit"></i> Edit Resep
        </h1>
    </div>
</div>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('recipes.update', $recipe->slug) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div class="mb-4">
                            <label for="title" class="form-label fw-bold">
                                <i class="fas fa-heading"></i> Judul Resep <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('title') is-invalid @enderror" 
                                   id="title" 
                                   name="title" 
                                   value="{{ old('title', $recipe->title) }}" 
                                   required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div class="mb-4">
                            <label for="category_id" class="form-label fw-bold">
                                <i class="fas fa-tag"></i> Kategori <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('category_id') is-invalid @enderror" 
                                    id="category_id" 
                                    name="category_id" 
                                    required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ old('category_id', $recipe->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Ingredients -->
                        <div class="mb-4">
                            <label for="ingredients" class="form-label fw-bold">
                                <i class="fas fa-list-ul"></i> Bahan-Bahan <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('ingredients') is-invalid @enderror" 
                                      id="ingredients" 
                                      name="ingredients" 
                                      rows="8" 
                                      required>{{ old('ingredients', $recipe->ingredients) }}</textarea>
                            @error('ingredients')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Method/Steps -->
                        <div class="mb-4">
                            <label for="method" class="form-label fw-bold">
                                <i class="fas fa-clipboard-list"></i> Cara Membuat <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('method') is-invalid @enderror" 
                                      id="method" 
                                      name="method" 
                                      rows="10" 
                                      required>{{ old('method', $recipe->method) }}</textarea>
                            @error('method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tips -->
                        <div class="mb-4">
                            <label for="tips" class="form-label fw-bold">
                                <i class="fas fa-lightbulb"></i> Tips & Trik (Opsional)
                            </label>
                            <textarea class="form-control @error('tips') is-invalid @enderror" 
                                      id="tips" 
                                      name="tips" 
                                      rows="4">{{ old('tips', $recipe->tips) }}</textarea>
                            @error('tips')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Current Thumbnail -->
                        @if($recipe->thumbnail)
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-image"></i> Foto Saat Ini
                                </label>
                                <div>
                                    <img src="{{ asset('storage/' . $recipe->thumbnail) }}" 
                                         alt="{{ $recipe->title }}" 
                                         class="img-thumbnail" 
                                         style="max-width: 300px;">
                                </div>
                            </div>
                        @endif

                        <!-- New Thumbnail Image -->
                        <div class="mb-4">
                            <label for="thumbnail" class="form-label fw-bold">
                                <i class="fas fa-image"></i> Ganti Foto Resep (Opsional)
                            </label>
                            <input type="file" 
                                   class="form-control @error('thumbnail') is-invalid @enderror" 
                                   id="thumbnail" 
                                   name="thumbnail" 
                                   accept="image/*">
                            @error('thumbnail')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengganti foto.</small>
                            
                            <!-- Image Preview -->
                            <div id="imagePreview" class="mt-3" style="display: none;">
                                <img id="preview" src="" alt="Preview" class="img-thumbnail" style="max-width: 300px;">
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="fas fa-save"></i> Update Resep
                            </button>
                            <a href="{{ route('recipes.show', $recipe->slug) }}" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Image preview
    document.getElementById('thumbnail').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').style.display = 'block';
                document.getElementById('preview').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
@endsection
