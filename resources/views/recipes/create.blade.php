@extends('app')

@section('title', 'Tambah Resep Baru')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="display-5 fw-bold mb-0">
            <i class="fas fa-plus-circle"></i> Tambah Resep Baru
        </h1>
    </div>
</div>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('recipes.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Title -->
                        <div class="mb-4">
                            <label for="title" class="form-label fw-bold">
                                <i class="fas fa-heading"></i> Judul Resep <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('title') is-invalid @enderror" 
                                   id="title" 
                                   name="title" 
                                   value="{{ old('title') }}" 
                                   placeholder="Contoh: Rendang Daging Sapi Khas Padang"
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
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                                      placeholder="Tuliskan bahan-bahan yang diperlukan (pisahkan dengan enter)
Contoh:
500 gram daging sapi
2 liter santan kelapa
5 siung bawang merah
3 siung bawang putih
..."
                                      required>{{ old('ingredients') }}</textarea>
                            @error('ingredients')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Tuliskan setiap bahan dalam baris terpisah</small>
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
                                      placeholder="Tuliskan langkah-langkah memasak secara detail
Contoh:
1. Haluskan bumbu: bawang merah, bawang putih, kemiri, dan cabai
2. Tumis bumbu halus hingga harum
3. Masukkan daging, aduk hingga berubah warna
..."
                                      required>{{ old('method') }}</textarea>
                            @error('method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Tuliskan langkah-langkah dengan jelas dan detail</small>
                        </div>

                        <!-- Tips -->
                        <div class="mb-4">
                            <label for="tips" class="form-label fw-bold">
                                <i class="fas fa-lightbulb"></i> Tips & Trik (Opsional)
                            </label>
                            <textarea class="form-control @error('tips') is-invalid @enderror" 
                                      id="tips" 
                                      name="tips" 
                                      rows="4" 
                                      placeholder="Bagikan tips atau trik khusus untuk resep ini...">{{ old('tips') }}</textarea>
                            @error('tips')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Thumbnail Image -->
                        <div class="mb-4">
                            <label for="thumbnail" class="form-label fw-bold">
                                <i class="fas fa-image"></i> Foto Resep (Opsional)
                            </label>
                            <input type="file" 
                                   class="form-control @error('thumbnail') is-invalid @enderror" 
                                   id="thumbnail" 
                                   name="thumbnail" 
                                   accept="image/*">
                            @error('thumbnail')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                            
                            <!-- Image Preview -->
                            <div id="imagePreview" class="mt-3" style="display: none;">
                                <img id="preview" src="" alt="Preview" class="img-thumbnail" style="max-width: 300px;">
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success btn-lg px-5">
                                <i class="fas fa-save"></i> Simpan Resep
                            </button>
                            <a href="{{ route('recipes.index') }}" class="btn btn-outline-secondary btn-lg">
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
