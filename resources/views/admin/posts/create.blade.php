@extends('layouts.app')

@section('title', '| Buat Postingan Baru')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3"><i class="bi bi-plus-circle"></i> Buat Postingan Baru</h1>
            <p class="text-muted">Tulis artikel harian atau berita terbaru</p>
        </div>
        <div>
            <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary me-2">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button type="submit" form="post-form" class="btn btn-success">
                <i class="bi bi-check-circle"></i> Publikasikan
            </button>
        </div>
    </div>

    <form id="post-form" action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Title -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">title Postingan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title') }}" 
                                   placeholder="Masukkan title yang menarik...">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Tips: Gunakan title yang deskriptif dan menarik perhatian</small>
                        </div>

                        <!-- Slug (Auto generated) -->
                        <div class="mb-3">
                            <label for="slug" class="form-label">URL Slug</label>
                            <div class="input-group">
                                <span class="input-group-text">{{ url('/post') }}/</span>
                                <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                       id="slug" name="slug" value="{{ old('slug') }}" 
                                       placeholder="url-friendly-slug">
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Akan dibuat otomatis dari title jika kosong</small>
                        </div>
                    </div>
                </div>

                <!-- Content Editor -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="bi bi-text-paragraph"></i> Konten Artikel</h6>
                    </div>
                    <div class="card-body">
                        <!-- Excerpt -->
                        <div class="mb-3">
                            <label for="excerpt" class="form-label">Ringkasan (Excerpt)</label>
                            <textarea class="form-control @error('excerpt') is-invalid @enderror" 
                                      id="excerpt" name="excerpt" rows="2" 
                                      placeholder="Ringkasan singkat artikel (akan ditampilkan di daftar artikel)">{{ old('excerpt') }}</textarea>
                            @error('excerpt')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Content -->
                        <div class="mb-3">
                            <label for="content" class="form-label">Konten Lengkap <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('content') is-invalid @enderror" 
                                      id="content" name="content" rows="15" 
                                      placeholder="Tulis konten artikel lengkap di sini...">{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Content Tools -->
                        <div class="border-top pt-3">
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> 
                                Tips: Gunakan paragraf pendek, heading, dan list untuk kemudahan baca
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Featured Image -->
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="bi bi-image"></i> Gambar Utama</h6>
                    </div>
                    <div class="card-body">
                        <div class="upload-area border-dashed border-2 border-secondary rounded p-4 text-center @error('featured_image') border-danger @enderror" 
                             onclick="document.getElementById('featured_image').click()">
                            <div id="image-preview" class="d-none">
                                <img id="preview-img" src="" alt="Preview" class="img-fluid rounded mb-3" style="max-height: 200px;">
                                <p class="mb-2"><strong id="file-name"></strong></p>
                                <small class="text-muted">Klik untuk ganti gambar</small>
                            </div>
                            <div id="image-placeholder">
                                <i class="bi bi-image display-1 text-muted"></i>
                                <h6 class="mt-3">Upload Gambar Utama</h6>
                                <p class="text-muted mb-0">Format: JPG, PNG (Max: 2MB)</p>
                                <small class="text-muted">Opsional - akan ditampilkan sebagai thumbnail</small>
                            </div>
                        </div>
                        <input type="file" class="form-control d-none @error('featured_image') is-invalid @enderror" 
                               id="featured_image" name="featured_image" accept="image/*">
                        @error('featured_image')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Publish Settings -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="bi bi-gear"></i> Pengaturan Publikasi</h6>
                    </div>
                    <div class="card-body">
                        <!-- Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status', 'published') == 'published' ? 'selected' : '' }}>Dipublikasikan</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Publish Date -->
                        <div class="mb-3">
                            <label for="published_at" class="form-label">Tanggal Publikasi</label>
                            <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror" 
                                   id="published_at" name="published_at" 
                                   value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}">
                            @error('published_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Kosongkan untuk publikasi sekarang</small>
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <pre>{{ $categories->toJson(JSON_PRETTY_PRINT) }}</pre>
                          <select class="form-select @error('category_id') is-invalid @enderror" 
        id="category_id" name="category_id" required>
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
                            <small class="text-muted">
                                <a href="{{ route('admin.categories.create') }}" target="_blank" class="text-primary">
                                    <i class="bi bi-plus-circle"></i> Tambah kategori baru
                                </a>
                            </small>
                        </div>

                        <!-- Tags -->
                        <div class="mb-3">
                            <label for="tags" class="form-label">Tags</label>
                            <input type="text" class="form-control @error('tags') is-invalid @enderror" 
                                   id="tags" name="tags" value="{{ old('tags') }}" 
                                   placeholder="berita, informasi, terbaru">
                            @error('tags')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Pisahkan dengan koma</small>
                        </div>
                    </div>
                </div>

                <!-- SEO Settings -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0"><i class="bi bi-search"></i> SEO</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Meta Description</label>
                            <textarea class="form-control @error('meta_description') is-invalid @enderror" 
                                      id="meta_description" name="meta_description" rows="3" 
                                      placeholder="Deskripsi singkat untuk search engine (160 karakter)">{{ old('meta_description') }}</textarea>
                            @error('meta_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Optimal: 150-160 karakter</small>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0"><i class="bi bi-bar-chart"></i> Statistik Cepat</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <small>Total Postingan:</small>
                            <small><strong>{{ $posts_count ?? 0 }}</strong></small>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <small>Draft:</small>
                            <small><strong>{{ $drafts_count ?? 0 }}</strong></small>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small>Publikasi Hari Ini:</small>
                            <small><strong>{{ $today_posts ?? 0 }}</strong></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
.upload-area {
    cursor: pointer;
    transition: all 0.3s ease;
}
.upload-area:hover {
    background-color: #f8f9fa;
    border-color: #0d6efd !important;
}
.border-dashed {
    border-style: dashed !important;
}
</style>

<script>
// Auto generate slug from title
document.getElementById('title').addEventListener('input', function(e) {
    const slug = e.target.value
        .toLowerCase()
        .replace(/[^a-z0-9 -]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim('-');
    document.getElementById('slug').value = slug;
});

// Image preview
document.getElementById('featured_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('file-name').textContent = file.name;
            document.getElementById('image-preview').classList.remove('d-none');
            document.getElementById('image-placeholder').classList.add('d-none');
        }
        reader.readAsDataURL(file);
    }
});

// Auto save draft every 2 minutes (optional)
setInterval(function() {
    const formData = new FormData(document.getElementById('post-form'));
    formData.set('status', 'draft');
    
    // You can implement auto-save functionality here
    console.log('Auto-save triggered');
}, 120000);
</script>
@endsection