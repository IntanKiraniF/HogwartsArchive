@extends('layouts.admin')
@section('title', '| Buat Berita - Admin')
@section('content')

<!-- NAVBAR -->
<nav class="hp-navbar">
  <div class="container d-flex justify-content-between align-items-center">
    <a href="{{ route('home') }}" class="hp-logo">
      <img src="{{ asset('images/harrypotter.png') }}" alt="Logo Hogwarts" class="logo-img">
    </a>
    <ul class="hp-menu d-flex list-unstyled mb-0">
      <li><a href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
      <li><a href="{{ route('admin.news.index') }}" class="active">Kelola News</a></li>
      <li><a href="{{ route('admin.galleries.index') }}">Kelola Gallery</a></li>
      <li><a href="{{ route('admin.categories.index') }}">Categories</a></li>
    </ul>
    <div class="hp-admin-profile d-flex align-items-center">
      <span class="text-light me-3">Admin Panel</span>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-warning btn-sm">
          <i class="bi bi-box-arrow-right"></i> Logout
        </button>
      </form>
    </div>
  </div>
</nav>

<!-- HEADER -->
<div class="hp-admin-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">
                    <i class="bi bi-plus-circle me-3"></i>
                    Buat Berita Baru
                </h1>
                <p class="page-subtitle">Tambahkan artikel berita baru untuk komunitas Hogwarts</p>
            </div>
            <a href="{{ route('admin.news.index') }}" class="btn btn-back">
                <i class="bi bi-arrow-left me-2"></i>
                Kembali ke Kelola News
            </a>
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="hp-admin-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <!-- Form Card -->
                <div class="hp-admin-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-newspaper me-2"></i>
                            Form Artikel Berita
                        </h5>
                    </div>
                    <div class="card-body">
                        
                        <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <!-- Title -->
                            <div class="mb-4">
                                <label for="title" class="form-label">
                                    <i class="bi bi-card-heading me-2"></i>
                                    Judul Berita
                                </label>
                                <input type="text" 
                                       name="title" 
                                       id="title" 
                                       class="form-control hp-input @error('title') is-invalid @enderror" 
                                       placeholder="Masukkan judul berita yang menarik..."
                                       value="{{ old('title') }}"
                                       required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Category -->
                            <div class="mb-4">
                                <label for="category_id" class="form-label">
                                    <i class="bi bi-bookmark me-2"></i>
                                    Kategori (Opsional)
                                </label>
                                <select name="category_id" 
                                        id="category_id" 
                                        class="form-control hp-input @error('category_id') is-invalid @enderror">
                                    <option value="">Pilih kategori...</option>
                                    @if(isset($categories))
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                          <!-- Featured Image -->
                            <div class="mb-4">
                                <label for="featured_image" class="form-label">
                                    <i class="bi bi-image me-2"></i>
                                    Gambar Utama
                                </label>
                                <input type="file" 
                                       name="featured_image" 
                                       id="featured_image" 
                                       accept="image/*"
                                       class="form-control hp-input @error('featured_image') is-invalid @enderror"
                                       onchange="previewImage(event)">
                                @error('featured_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                
                                <!-- Image Preview -->
                                <div id="imagePreview" class="mt-3" style="display: none;">
                                    <img id="preview" class="img-thumbnail" style="max-width: 300px; max-height: 200px;" alt="Preview">
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="mb-4">
                                <label for="content" class="form-label">
                                    <i class="bi bi-file-earmark-text me-2"></i>
                                    Konten Berita
                                </label>
                                <textarea name="content" 
                                          id="content" 
                                          rows="12" 
                                          class="form-control hp-input @error('content') is-invalid @enderror" 
                                          placeholder="Tulis konten berita di sini..."
                                          required>{{ old('content') }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Tulis konten berita yang informatif dan menarik untuk dibaca.
                                </small>
                            </div>

                            <!-- Excerpt -->
                            <div class="mb-4">
                                <label for="excerpt" class="form-label">
                                    <i class="bi bi-card-text me-2"></i>
                                    Ringkasan (Opsional)
                                </label>
                                <textarea name="excerpt" 
                                          id="excerpt" 
                                          rows="3" 
                                          class="form-control hp-input @error('excerpt') is-invalid @enderror" 
                                          placeholder="Ringkasan singkat artikel...">{{ old('excerpt') }}</textarea>
                                @error('excerpt')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Jika kosong, akan otomatis menggunakan 150 karakter pertama dari konten.
                                </small>
                            </div>

                            <!-- Status -->
                            <div class="mb-5">
                                <label class="form-label">
                                    <i class="bi bi-toggle2-on me-2"></i>
                                    Status Publikasi
                                </label>
                                <div class="hp-radio-group">
                                    <div class="form-check">
                                        <input class="form-check-input" 
                                               type="radio" 
                                               name="status" 
                                               value="published" 
                                               id="published"
                                               {{ old('status', 'published') == 'published' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="published">
                                            <i class="bi bi-check-circle text-success me-2"></i>
                                            Publikasikan Sekarang
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" 
                                               type="radio" 
                                               name="status" 
                                               value="draft" 
                                               id="draft"
                                               {{ old('status') == 'draft' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="draft">
                                            <i class="bi bi-file-earmark text-warning me-2"></i>
                                            Simpan sebagai Draft
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-between pt-4 border-top">
                                <a href="{{ route('admin.news.index') }}" class="btn btn-cancel">
                                    <i class="bi bi-x-circle me-2"></i>
                                    Batal
                                </a>
                                
                                <button type="submit" class="btn btn-save">
                                    <i class="bi bi-check-circle me-2"></i>
                                    Simpan Berita
                                </button>
                            </div>
                            
                        </form>
                        
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>

<style>
/* Import Fonts */
@import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap');

/* CSS Variables */
:root {
  --primary-gold: #f5d547;
  --dark-gold: #a38c20;
  --deep-black: #0c0c0c;
  --dark-gray: #1c1c1c;
  --medium-gray: #2d2d2d;
  --light-text: #f5f5f5;
  --magical-purple: #6a4c93;
  --forest-green: #2d5016;
}

/* Reset dan Base */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Poppins', sans-serif;
  background: var(--deep-black);
  color: var(--light-text);
  overflow-x: hidden;
}

/* NAVBAR STYLES */
.hp-navbar {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  background: rgba(0, 0, 0, 0.95);
  backdrop-filter: blur(10px);
  padding: 15px 0;
  z-index: 1000;
  transition: all 0.3s ease;
  border-bottom: 1px solid rgba(245, 213, 71, 0.2);
}

.hp-logo img {
  height: 50px;
  transition: transform 0.3s ease;
}

.hp-logo:hover img {
  transform: scale(1.05);
}

.hp-menu {
  display: flex;
  gap: 2rem;
  margin: 0;
  align-items: center;
}

.hp-menu li a {
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
  text-decoration: none;
  font-size: 1.1rem;
  font-weight: 500;
  padding: 8px 0;
  position: relative;
  transition: all 0.3s ease;
}

.hp-menu li a::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: 0;
  height: 2px;
  width: 0%;
  background: linear-gradient(45deg, var(--primary-gold), var(--magical-purple));
  transition: width 0.3s ease;
}

.hp-menu li a:hover::after,
.hp-menu li a.active::after {
  width: 100%;
}

.hp-menu li a:hover,
.hp-menu li a.active {
  color: #fff;
}

/* HEADER */
.hp-admin-header {
  background: 
    linear-gradient(135deg, #0c0c0c 0%, #1c1c1c 50%, #2d2d2d 100%),
    url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="stars" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r="0.5" fill="%23f5d547" opacity="0.3"/><circle cx="18" cy="12" r="0.3" fill="%23ffffff" opacity="0.2"/><circle cx="10" cy="18" r="0.4" fill="%23f5d547" opacity="0.25"/></pattern></defs><rect width="100%" height="100%" fill="url(%23stars)"/></svg>');
  background-size: cover, 100px 100px;
  padding: 120px 0 60px;
  position: relative;
}

.hp-admin-header::before {
  content: '';
  position: absolute;
  inset: 0;
  background: 
    radial-gradient(ellipse at top left, rgba(106, 76, 147, 0.1) 0%, transparent 50%),
    radial-gradient(ellipse at bottom right, rgba(245, 213, 71, 0.08) 0%, transparent 50%);
  z-index: 1;
}

.hp-admin-header .container {
  position: relative;
  z-index: 2;
}

.page-title {
  color: #f5d547;
  font-family: 'Cinzel', serif;
  font-size: 2.2rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
}

.page-subtitle {
  color: rgba(255, 255, 255, 0.8);
  font-size: 1rem;
  margin-bottom: 0;
}

.btn-back {
  background: rgba(245, 213, 71, 0.1);
  color: var(--primary-gold);
  border: 2px solid rgba(245, 213, 71, 0.3);
  padding: 10px 20px;
  border-radius: 25px;
  text-decoration: none;
  font-family: 'Cinzel', serif;
  font-weight: 500;
  transition: all 0.3s ease;
  backdrop-filter: blur(10px);
}

.btn-back:hover {
  background: rgba(245, 213, 71, 0.2);
  color: #ffd700;
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(245, 213, 71, 0.2);
}

/* MAIN WRAPPER */
.hp-admin-wrapper {
  background: 
    linear-gradient(135deg, #0c0c0c 0%, #1c1c1c 50%, #2d2d2d 100%),
    url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="stars" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r="0.5" fill="%23f5d547" opacity="0.3"/><circle cx="18" cy="12" r="0.3" fill="%23ffffff" opacity="0.2"/><circle cx="10" cy="18" r="0.4" fill="%23f5d547" opacity="0.25"/></pattern></defs><rect width="100%" height="100%" fill="url(%23stars)"/></svg>');
  background-size: cover, 100px 100px;
  min-height: 100vh;
  padding: 50px 0;
}

/* ADMIN CARD */
.hp-admin-card {
  background: rgba(0, 0, 0, 0.8);
  border-radius: 20px;
  border: 2px solid rgba(245, 213, 71, 0.3);
  backdrop-filter: blur(15px);
  overflow: hidden;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
}

.hp-admin-card .card-header {
  background: linear-gradient(45deg, rgba(245, 213, 71, 0.2), rgba(106, 76, 147, 0.2));
  border-bottom: 2px solid rgba(245, 213, 71, 0.3);
  padding: 1.5rem;
}

.hp-admin-card .card-header h5 {
  color: #f5d547;
  font-family: 'Cinzel', serif;
  font-weight: 600;
}

.hp-admin-card .card-body {
  padding: 2rem;
}

/* FORM STYLES */
.form-label {
  color: var(--primary-gold);
  font-weight: 600;
  font-family: 'Cinzel', serif;
  font-size: 1rem;
  margin-bottom: 0.5rem;
}

.hp-input {
  background: rgba(255, 255, 255, 0.05);
  border: 2px solid rgba(245, 213, 71, 0.3);
  border-radius: 10px;
  color: #fff;
  padding: 12px 15px;
  font-size: 0.95rem;
  transition: all 0.3s ease;
  backdrop-filter: blur(5px);
}

.hp-input:focus {
  background: rgba(255, 255, 255, 0.08);
  border-color: var(--primary-gold);
  box-shadow: 0 0 0 0.2rem rgba(245, 213, 71, 0.25);
  color: #fff;
}

.hp-input::placeholder {
  color: rgba(255, 255, 255, 0.5);
}

select.hp-input#category_id {
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  background-image: linear-gradient(45deg, transparent 50%, var(--primary-gold) 50%),
    linear-gradient(135deg, var(--primary-gold) 50%, transparent 50%);
  background-position: calc(100% - 18px) calc(50% - 3px),
    calc(100% - 12px) calc(50% + 3px);
  background-size: 6px 6px,
    6px 6px;
  background-repeat: no-repeat;
  padding-right: 40px;
}

select.hp-input#category_id option {
  background: #0c0c0c;
  color: #f5f5f5;
}

/* Textarea specific */
textarea.hp-input {
  resize: vertical;
  min-height: 120px;
}

/* File input */
input[type="file"].hp-input {
  padding: 8px 12px;
}

input[type="file"].hp-input::file-selector-button {
  background: linear-gradient(45deg, var(--primary-gold), #ffd700);
  color: var(--deep-black);
  border: none;
  border-radius: 6px;
  padding: 6px 12px;
  margin-right: 12px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

input[type="file"].hp-input::file-selector-button:hover {
  background: linear-gradient(45deg, #ffd700, var(--primary-gold));
  transform: translateY(-1px);
}

/* Radio Group */
.hp-radio-group {
  background: rgba(245, 213, 71, 0.05);
  border-radius: 10px;
  padding: 1rem;
  border: 1px solid rgba(245, 213, 71, 0.2);
}

.form-check {
  margin-bottom: 0.5rem;
}

.form-check:last-child {
  margin-bottom: 0;
}

.form-check-input {
  background-color: rgba(255, 255, 255, 0.1);
  border-color: rgba(245, 213, 71, 0.5);
}

.form-check-input:checked {
  background-color: var(--primary-gold);
  border-color: var(--primary-gold);
}

.form-check-input:focus {
  box-shadow: 0 0 0 0.25rem rgba(245, 213, 71, 0.25);
}

.form-check-label {
  color: rgba(255, 255, 255, 0.9);
  font-weight: 500;
  cursor: pointer;
}

/* Action Buttons */
.btn-cancel {
  background: rgba(108, 117, 125, 0.2);
  color: #adb5bd;
  border: 2px solid rgba(108, 117, 125, 0.3);
  padding: 12px 25px;
  border-radius: 25px;
  text-decoration: none;
  font-family: 'Cinzel', serif;
  font-weight: 600;
  transition: all 0.3s ease;
}

.btn-cancel:hover {
  background: rgba(108, 117, 125, 0.3);
  color: #fff;
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(108, 117, 125, 0.2);
}

.btn-save {
  background: linear-gradient(45deg, #28a745, #20c997);
  color: #fff;
  border: 2px solid #28a745;
  padding: 12px 30px;
  border-radius: 25px;
  font-family: 'Cinzel', serif;
  font-weight: 600;
  transition: all 0.3s ease;
}

.btn-save:hover {
  background: linear-gradient(45deg, #20c997, #28a745);
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
}

/* Invalid Feedback */
.is-invalid {
  border-color: #dc3545;
}

.invalid-feedback {
  color: #dc3545;
  font-size: 0.875rem;
  margin-top: 0.25rem;
}

/* Small text */
.text-muted {
  color: rgba(255, 255, 255, 0.6) !important;
  font-size: 0.875rem;
}

/* RESPONSIVE DESIGN */
@media (max-width: 992px) {
  .hp-menu {
    display: none;
  }
  
  .page-title {
    font-size: 1.8rem;
  }
  
  .hp-admin-header {
    padding: 100px 0 50px;
  }
  
  .hp-admin-header .d-flex {
    flex-direction: column;
    text-align: center;
    gap: 1rem;
  }
}

@media (max-width: 768px) {
  .hp-admin-card .card-body {
    padding: 1.5rem;
  }
  
  .page-title {
    font-size: 1.6rem;
  }
  
  .btn-back,
  .btn-cancel,
  .btn-save {
    padding: 10px 20px;
    font-size: 0.9rem;
  }
  
  .d-flex.justify-content-between {
    flex-direction: column;
    gap: 1rem;
  }
  
  .btn-cancel,
  .btn-save {
    width: 100%;
    text-align: center;
  }
}

@media (max-width: 576px) {
  .hp-navbar {
    padding: 10px 0;
  }
  
  .hp-logo img {
    height: 40px;
  }
  
  .hp-admin-header {
    padding: 90px 0 40px;
  }
  
  .page-title {
    font-size: 1.4rem;
  }
  
  .page-subtitle {
    font-size: 0.9rem;
  }
  
  .hp-admin-card .card-body {
    padding: 1rem;
  }
  
  .form-label {
    font-size: 0.9rem;
  }
  
  .hp-input {
    padding: 10px 12px;
    font-size: 0.9rem;
  }
}

/* Custom Scrollbar */
::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: var(--deep-black);
}

::-webkit-scrollbar-thumb {
  background: linear-gradient(45deg, var(--primary-gold), var(--dark-gold));
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(45deg, #ffd700, var(--primary-gold));
}
</style>

<script>
// Image Preview Function
function previewImage(event) {
    const file = event.target.files[0];
    const previewDiv = document.getElementById('imagePreview');
    const previewImg = document.getElementById('preview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewDiv.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        previewDiv.style.display = 'none';
    }
}

// Auto-resize textarea
document.getElementById('content').addEventListener('input', function() {
    this.style.height = 'auto';
    this.style.height = Math.max(this.scrollHeight, 200) + 'px';
});

// Remove warning when form is submitted
document.querySelector('form').addEventListener('submit', () => {
    formChanged = false;
    window.removeEventListener('beforeunload', beforeUnloadHandler);
});

// Bungkus beforeunload dalam function biar bisa dihapus
function beforeUnloadHandler(e) {
    if (formChanged) {
        e.preventDefault();
        e.returnValue = '';
    }
}

// Daftarkan event
window.addEventListener('beforeunload', beforeUnloadHandler);

    if (!title) {
        e.preventDefault();
        alert('Judul berita harus diisi!');
        document.getElementById('title').focus();
        return;
    }
    
    if (!content) {
        e.preventDefault();
        alert('Konten berita harus diisi!');
        document.getElementById('content').focus();
        return;
    }
    
    // Show loading state
    const submitBtn = document.querySelector('.btn-save');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Menyimpan...';
    submitBtn.disabled = true;
    
    // Re-enable button after 5 seconds (fallback)
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 5000);
});

// Unsaved changes warning
let formChanged = false;
const formInputs = document.querySelectorAll('input, textarea, select');

formInputs.forEach(input => {
    input.addEventListener('change', () => {
        formChanged = true;
    });
});

window.addEventListener('beforeunload', (e) => {
    if (formChanged) {
        e.preventDefault();
        e.returnValue = '';
    }
});

// Remove warning when form is submitted
document.querySelector('form').addEventListener('submit', () => {
    formChanged = false;
});
</script>

@endsection