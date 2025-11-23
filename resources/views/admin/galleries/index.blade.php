@extends('layouts.admin')

@section('title', '| Galeri')

@section('content')
<style>
    body {
        background: radial-gradient(circle at top, #151b2e 0%, #050712 55%, #050712 100%);
        color: #fdf5e6;
    }

    .gallery-admin-wrapper {
        padding: 20px 15px 40px;
    }

    .gallery-page-title {
        color: #f5d547;
        font-family: 'Cinzel', serif;
        font-weight: 700;
    }

    .gallery-subtitle {
        color: rgba(255, 255, 255, 0.7);
    }

    .hogwarts-stats-card {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 18px 16px;
        border: 1px solid rgba(245, 213, 71, 0.25);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        text-align: center;
    }

    .hogwarts-stats-card .stats-icon {
        font-size: 1.8rem;
        color: #f5d547;
        margin-bottom: 8px;
    }

    .hogwarts-stats-card .stats-number {
        font-family: 'Cinzel', serif;
        font-size: 1.6rem;
        font-weight: 700;
        color: #f5d547;
        margin-bottom: 4px;
    }

    .hogwarts-stats-card .stats-label {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.75);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .gallery-form-card,
    .gallery-table-card {
        background: rgba(0, 0, 0, 0.85);
        border-radius: 18px;
        border: 1px solid rgba(245, 213, 71, 0.3);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.7);
        margin-top: 20px;
    }

    .gallery-form-card .card-header,
    .gallery-table-card .card-header {
        border-bottom-color: rgba(245, 213, 71, 0.25);
        background: rgba(245, 213, 71, 0.08);
        color: #f5d547;
        font-family: 'Cinzel', serif;
        font-weight: 600;
    }

    .gallery-form-card .card-body,
    .gallery-table-card .card-body {
        padding: 1.5rem 1.75rem;
    }

    .gallery-form-card .form-label {
        color: #f5d547;
        font-weight: 600;
    }

    .gallery-form-card .form-control,
    .gallery-form-card .form-select {
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid rgba(245, 213, 71, 0.3);
        border-radius: 10px;
        color: #fff;
    }

    .gallery-form-card .form-control:focus,
    .gallery-form-card .form-select:focus {
        background: rgba(255, 255, 255, 0.08);
        border-color: #f5d547;
        box-shadow: 0 0 0 0.2rem rgba(245, 213, 71, 0.25);
    }

    .gallery-form-card .form-control::placeholder {
        color: rgba(255, 255, 255, 0.5);
    }

    .btn-save-gallery {
        background: linear-gradient(45deg, #28a745, #20c997);
        color: #fff;
        border: 2px solid #28a745;
        border-radius: 25px;
        padding: 10px 26px;
        font-family: 'Cinzel', serif;
        font-weight: 600;
    }

    .btn-save-gallery:hover {
        background: linear-gradient(45deg, #20c997, #28a745);
        box-shadow: 0 8px 20px rgba(40, 167, 69, 0.4);
        color: #fff;
    }

    .table-dark-gallery {
        color: #fdf5e6;
        margin-bottom: 0;
    }

    .table-dark-gallery thead {
        background: #ffffff;
    }

    .table-dark-gallery thead th {
        border-bottom-color: rgba(0, 0, 0, 0.08);
        color: #222222;
    }

    .table-dark-gallery tbody tr {
        background-color: rgba(0, 0, 0, 0.6);
        border-color: rgba(245, 213, 71, 0.08);
    }

    .table-dark-gallery tbody tr:hover {
        background-color: rgba(245, 213, 71, 0.06);
    }

    .table-dark-gallery tbody tr td.text-muted {
        background-color: rgba(13, 110, 253, 0.18); /* biru gelap transparan */
        color: #9ec5fe !important; /* biru muda */
    }

    .badge-status-active {
        background-color: #198754;
    }

    .badge-status-inactive {
        background-color: #6c757d;
    }

    .img-thumbnail-gallery {
        max-width: 140px;
        border-radius: 10px;
        border: 2px solid rgba(245, 213, 71, 0.3);
        background-color: #000;
    }
</style>

<div class="container-fluid gallery-admin-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 gallery-page-title"><i class="bi bi-images me-2"></i>Manajemen Galeri</h1>
            <p class="gallery-subtitle mb-0">Kelola foto galeri dan tambahkan foto baru langsung dari halaman ini.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Stats Ringkas --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="hogwarts-stats-card">
                <div class="stats-icon"><i class="bi bi-images"></i></div>
                <div class="stats-number">{{ $stats['total'] ?? 0 }}</div>
                <div class="stats-label">Total Gallery</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="hogwarts-stats-card">
                <div class="stats-icon"><i class="bi bi-check-circle"></i></div>
                <div class="stats-number">{{ $stats['active'] ?? 0 }}</div>
                <div class="stats-label">Active</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="hogwarts-stats-card">
                <div class="stats-icon"><i class="bi bi-slash-circle"></i></div>
                <div class="stats-number">{{ $stats['inactive'] ?? 0 }}</div>
                <div class="stats-label">Inactive</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="hogwarts-stats-card">
                <div class="stats-icon"><i class="bi bi-heart"></i></div>
                <div class="stats-number">{{ $stats['total_likes'] ?? 0 }}</div>
                <div class="stats-label">Total Likes</div>
            </div>
        </div>
    </div>

    {{-- Form Tambah Foto Cepat --}}
    <div class="card gallery-form-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-plus-circle me-2"></i>Tambah Foto Galeri</span>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="title" class="form-label">Judul Foto</label>
                        <input type="text" name="title" id="title" class="form-control" 
                               placeholder="Masukkan judul foto..." required>
                    </div>

                    <div class="col-md-3">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select name="category_id" id="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="active">Aktif</option>
                            <option value="inactive">Tidak Aktif</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="description" class="form-label">Deskripsi (Opsional)</label>
                        <textarea name="description" id="description" rows="2" class="form-control" 
                                  placeholder="Deskripsi singkat foto..."></textarea>
                    </div>

                    <div class="col-md-4">
                        <label for="image" class="form-label">Upload Foto</label>
                        <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-save-gallery w-100">
                            <i class="bi bi-check-circle me-1"></i>Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Galeri --}}
    <div class="card gallery-table-card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-collection me-2"></i>Daftar Foto Galeri</span>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-dark-gallery align-middle">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($galleries as $gallery)
                        <tr>
                            <td>
                                @if($gallery->image_path)
                                    <img src="{{ asset($gallery->image_path) }}" 
                                         alt="{{ $gallery->title }}" 
                                         class="img-thumbnail-gallery">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-dark text-light border border-warning rounded" style="width: 140px; height: 80px;">
                                        <span>No Image</span>
                                    </div>
                                @endif
                            </td>
                            <td>{{ $gallery->title }}</td>
                            <td>{{ $gallery->category->name ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $gallery->status === 'active' ? 'badge-status-active' : 'badge-status-inactive' }}">
                                    {{ ucfirst($gallery->status) }}
                                </span>
                            </td>
                            <td>{{ $gallery->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('admin.galleries.edit', $gallery->id) }}" 
                                   class="btn btn-warning btn-sm me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" 
                                      method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin hapus foto ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada foto galeri.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $galleries->links() }}
            </div>
        </div>
    </div>
</div>
@endsection