@extends('layouts.admin')
@section('title', '| Tambah Galeri')
@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap');

:root {
  --primary-gold: #f5d547;
  --dark-gold: #a38c20;
  --deep-black: #0c0c0c;
  --dark-gray: #1c1c1c;
  --medium-gray: #2d2d2d;
  --light-text: #f5f5f5;
  --magical-purple: #6a4c93;
}

body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #0c0c0c 0%, #1c1c1c 50%, #2d2d2d 100%);
  color: var(--light-text);
  min-height: 100vh;
  padding-top: 100px;
}

.container {
  max-width: 800px;
}

.page-title {
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 2rem;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
}

.form-card {
  background: rgba(0, 0, 0, 0.8);
  border-radius: 20px;
  border: 2px solid rgba(245, 213, 71, 0.3);
  backdrop-filter: blur(15px);
  padding: 2rem;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
}

.form-label {
  color: var(--primary-gold);
  font-weight: 600;
  font-family: 'Cinzel', serif;
  margin-bottom: 0.5rem;
}

.form-control, .form-select {
  background: rgba(255, 255, 255, 0.05);
  border: 2px solid rgba(245, 213, 71, 0.3);
  border-radius: 10px;
  color: #fff;
  padding: 12px 15px;
  transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
  background: rgba(255, 255, 255, 0.08);
  border-color: var(--primary-gold);
  box-shadow: 0 0 0 0.2rem rgba(245, 213, 71, 0.25);
  color: #fff;
}

.form-control::placeholder {
  color: rgba(255, 255, 255, 0.5);
}

.form-select option {
  background: #1c1c1c;
  color: #fff;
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
  color: #fff;
}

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
}

.image-preview {
  margin-top: 1rem;
  display: none;
}

.image-preview img {
  max-width: 300px;
  max-height: 200px;
  border-radius: 10px;
  border: 2px solid rgba(245, 213, 71, 0.3);
}

.alert {
  border-radius: 10px;
  border: 1px solid;
  margin-bottom: 1.5rem;
}

.alert-danger {
  background: rgba(220, 53, 69, 0.2);
  border-color: rgba(220, 53, 69, 0.5);
  color: #f8d7da;
}

input[type="file"]::file-selector-button {
  background: linear-gradient(45deg, var(--primary-gold), #ffd700);
  color: var(--deep-black);
  border: none;
  border-radius: 6px;
  padding: 8px 16px;
  margin-right: 12px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

input[type="file"]::file-selector-button:hover {
  background: linear-gradient(45deg, #ffd700, var(--primary-gold));
  transform: translateY(-1px);
}
</style>

<div class="container">
    <h1 class="page-title">
        <i class="bi bi-plus-circle me-3"></i>
        Tambah Foto Galeri
    </h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">
        <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="title" class="form-label">
                    <i class="bi bi-card-heading me-2"></i>
                    Judul
                </label>
                <input type="text" 
                       name="title" 
                       id="title" 
                       class="form-control" 
                       placeholder="Masukkan judul foto..."
                       value="{{ old('title') }}"
                       required>
                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label for="category_id" class="form-label">
                    <i class="bi bi-bookmark me-2"></i>
                    Kategori
                </label>
                <select name="category_id" id="category_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="form-label">
                    <i class="bi bi-card-text me-2"></i>
                    Deskripsi (Opsional)
                </label>
                <textarea name="description" 
                          id="description" 
                          rows="3" 
                          class="form-control" 
                          placeholder="Tambahkan deskripsi foto...">{{ old('description') }}</textarea>
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label for="image" class="form-label">
                    <i class="bi bi-image me-2"></i>
                    Upload Foto
                </label>
                <input type="file" 
                       name="image" 
                       class="form-control" 
                       id="image" 
                       accept="image/*" 
                       onchange="previewImage(event)"
                       required>
                @error('image')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
                
                <div id="imagePreview" class="image-preview">
                    <img id="preview" alt="Preview">
                </div>
            </div>

            <div class="d-flex justify-content-between pt-3">
                <a href="{{ route('admin.galleries.index') }}" class="btn btn-cancel">
                    <i class="bi bi-x-circle me-2"></i>
                    Batal
                </a>
                
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-check-circle me-2"></i>
                    Simpan Foto
                </button>
            </div>
        </form>
    </div>
</div>

<script>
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
</script>

@endsection