@extends('layouts.admin')

@section('title', '| Tambah Kategori')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3"><i class="bi bi-plus-circle"></i> Tambah Kategori Baru</h1>
            <p class="text-muted">Buat kategori baru untuk postingan dan galeri.</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama kategori" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                           id="slug" name="slug" value="{{ old('slug') }}" placeholder="slug-kategori-baru">
                    <div class="form-text">Slug akan dibuat otomatis jika dikosongkan.</div>
                    @error('slug')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<style>
    .card.shadow-sm {
        background: rgba(0, 0, 0, 0.85);
        border-radius: 18px;
        border: 1px solid rgba(245, 213, 71, 0.3);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.7);
    }

    h1.h3 {
        color: #f5d547;
        font-family: 'Cinzel', serif;
        font-weight: 600;
    }

    .text-muted {
        color: rgba(255, 255, 255, 0.7) !important;
    }

    .card.shadow-sm .form-label {
        color: #f5d547;
        font-weight: 600;
    }

    .card.shadow-sm .form-control {
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid rgba(245, 213, 71, 0.3);
        border-radius: 10px;
        color: #fff;
    }

    .card.shadow-sm .form-control:focus {
        background: rgba(255, 255, 255, 0.08);
        border-color: #f5d547;
        box-shadow: 0 0 0 0.2rem rgba(245, 213, 71, 0.25);
    }

    .card.shadow-sm .form-control::placeholder {
        color: rgba(255, 255, 255, 0.5);
    }

    .btn-primary {
        background: linear-gradient(45deg, #f5d547, #b8941f);
        border-color: #f5d547;
        color: #050712;
        font-weight: 600;
    }

    .btn-primary:hover {
        background: linear-gradient(45deg, #ffd700, #f5d547);
        border-color: #ffd700;
        color: #050712;
    }

    .btn-outline-secondary {
        border-color: rgba(245, 245, 245, 0.4);
        color: #fdf5e6;
    }

    .btn-outline-secondary:hover {
        background: rgba(245, 245, 245, 0.08);
        border-color: #f5d547;
        color: #f5d547;
    }
</style>
@endsection