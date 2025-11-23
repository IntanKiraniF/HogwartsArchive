@extends('layouts.admin')

@section('title', '| Manajemen Kategori')

@section('content')
<div class="container-fluid category-admin-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 category-page-title"><i class="bi bi-tags me-2"></i>Manajemen Kategori</h1>
            <p class="category-subtitle mb-0">Kelola semua kategori untuk postingan dan galeri Anda.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card category-table-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-tags me-2"></i>Daftar Kategori</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Nama Kategori</th>
                            <th scope="col">Slug</th>
                            <th scope="col">Jumlah Post</th>
                            <th scope="col" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->slug }}</td>
                                <td>{{ $category->posts_count }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-outline-info me-1" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger delete-btn" 
                                            data-bs-toggle="modal" data-bs-target="#deleteModal" 
                                            data-action="{{ route('admin.categories.destroy', $category->id) }}" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3 d-flex justify-content-center">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
    </div>
</div>

<style>
    .category-admin-wrapper {
        padding: 20px 15px 40px;
    }

    .category-page-title {
        color: #f5d547;
        font-family: 'Cinzel', serif;
        font-weight: 700;
    }

    .category-subtitle {
        color: rgba(255, 255, 255, 0.7);
    }

    .category-table-card {
        background: rgba(0, 0, 0, 0.85);
        border-radius: 18px;
        border: 1px solid rgba(245, 213, 71, 0.3);
        color: #fdf5e6;
    }

    .category-table-card .card-header {
        border-bottom-color: rgba(245, 213, 71, 0.25);
        background: rgba(245, 213, 71, 0.08);
        color: #f5d547;
        font-family: 'Cinzel', serif;
        font-weight: 600;
    }

    .category-table-card table thead th {
        background: #ffffff;
        color: #222222;
        border-bottom-color: rgba(0, 0, 0, 0.08);
    }

    .btn-outline-info,
    .btn-outline-danger {
        border-width: 1.5px;
    }

    .modal-content {
        background: #151b2e;
        color: #fdf5e6;
        border-radius: 15px;
        border: 1px solid rgba(245, 213, 71, 0.4);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.7);
    }

    .modal-header {
        border-bottom-color: rgba(245, 213, 71, 0.2);
    }

    .modal-footer {
        border-top-color: rgba(245, 213, 71, 0.2);
    }

    .btn-secondary {
        background-color: #343a40;
        border-color: #343a40;
    }

    .btn-secondary:hover {
        background-color: #495057;
        border-color: #495057;
    }
</style>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus kategori ini? Tindakan ini tidak dapat dibatalkan.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const actionUrl = button.getAttribute('data-action');
            const deleteForm = document.getElementById('deleteForm');
            deleteForm.action = actionUrl;
        });
    });
</script>
@endsection 