@extends('layouts.admin')
@section('title', 'Kelola Jurusan')
@section('content')

<style>
    .jurusan-admin-wrapper {
        padding: 20px 15px 40px;
    }

    .jurusan-page-title {
        color: #f5d547;
        font-family: 'Cinzel', serif;
        font-weight: 700;
    }

    .jurusan-subtitle {
        color: rgba(255, 255, 255, 0.7);
    }

    .jurusan-table-card {
        background: rgba(0, 0, 0, 0.85);
        border-radius: 18px;
        border: 1px solid rgba(245, 213, 71, 0.3);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.7);
        margin-top: 20px;
    }

    .jurusan-table-card .card-header {
        border-bottom-color: rgba(245, 213, 71, 0.25);
        background: rgba(245, 213, 71, 0.08);
        color: #f5d547;
        font-family: 'Cinzel', serif;
        font-weight: 600;
    }

    .table-dark-jurusan {
        color: #fdf5e6;
        margin-bottom: 0;
    }

    .table-dark-jurusan thead {
        background: #ffffff;
    }

    .table-dark-jurusan thead th {
        border-bottom-color: rgba(0, 0, 0, 0.08);
        color: #222222;
    }

    .table-dark-jurusan tbody tr {
        background-color: rgba(0, 0, 0, 0.6);
        border-color: rgba(245, 213, 71, 0.08);
    }

    .table-dark-jurusan tbody tr:hover {
        background-color: rgba(245, 213, 71, 0.06);
    }

    .table-dark-jurusan tbody tr td.text-muted {
        background-color: rgba(13, 110, 253, 0.18);
        color: #9ec5fe !important;
    }

    .img-thumbnail-jurusan {
        max-width: 120px;
        border-radius: 10px;
        border: 2px solid rgba(245, 213, 71, 0.3);
        background-color: #000;
    }
</style>

<div class="container-fluid jurusan-admin-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h3 jurusan-page-title">Daftar Jurusan</h2>
            <p class="jurusan-subtitle mb-0">Kelola program keahlian dan kategori jurusan sekolah.</p>
        </div>
        <a href="{{ route('admin.jurusan.create') }}" class="btn btn-primary mb-0">Tambah Jurusan</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card jurusan-table-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-list-ul me-2"></i>Daftar Jurusan</span>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-dark-jurusan align-middle">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jurusans as $item)
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->category->name ?? '-' }}</td>
                            <td style="max-width: 300px;">
                                {{ \Illuminate\Support\Str::limit($item->description, 80) }}
                            </td>
                            <td>
                                @if($item->image && file_exists(public_path('uploads/jurusan/'.$item->image)))
                                    <img src="{{ asset('uploads/jurusan/'.$item->image) }}" 
                                         alt="{{ $item->name }}" class="img-thumbnail-jurusan">
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.jurusan.edit', $item->id) }}" class="btn btn-warning btn-sm me-1">Edit</a>
                                <form action="{{ route('admin.jurusan.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin hapus jurusan ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada jurusan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
