{{-- resources/views/admin/about/show.blade.php --}}
@extends('layouts.admin')

@section('title', 'Detail About')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail About</h1>
        <div class="d-flex gap-2">
            @if(!$about->is_active)
            <form action="{{ route('admin.about.activate', $about) }}" method="POST" class="d-inline">
                @csrf
                @method('PUT')
                <button type="submit" 
                        class="btn btn-success"
                        onclick="return confirm('Aktifkan about ini?')">
                    <i class="fas fa-check me-2"></i>Aktifkan
                </button>
            </form>
            @endif
            
            <a href="{{ route('admin.about.edit', $about) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            
            <a href="{{ route('about') }}" target="_blank" class="btn btn-info">
                <i class="fas fa-external-link-alt me-2"></i>Lihat Public
            </a>
            
            <a href="{{ route('admin.about.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Status Alert -->
    @if($about->is_active)
        <div class="alert alert-success mb-4">
            <i class="fas fa-check-circle me-2"></i>
            <strong>About ini sedang aktif</strong> dan ditampilkan di halaman publik.
        </div>
    @else
        <div class="alert alert-warning mb-4">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>About ini tidak aktif</strong> dan tidak ditampilkan di halaman publik.
        </div>
    @endif

    <!-- Content -->
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Hero Image -->
            @if($about->image)
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Gambar Hero</h6>
                </div>
                <div class="card-body p-0">
                    <img src="{{ asset('storage/' . $about->image) }}" 
                         class="w-100" 
                         style="max-height: 400px; object-fit: cover;">
                </div>
            </div>
            @endif

            <!-- Basic Information -->
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Dasar</h6>
                </div>
                <div class="card-body">
                    <h2 class="mb-3">{{ $about->title }}</h2>
                    <div class="text-muted">
                        {!! nl2br(e($about->description)) !!}
                    </div>
                </div>
            </div>

            <!-- Vision & Mission -->
            @if($about->vision || $about->mission)
            <div class="row mb-4">
                @if($about->vision)
                <div class="col-md-6">
                    <div class="card shadow h-100">
                        <div class="card-header bg-primary text-white">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-eye me-2"></i>
                                <h6 class="m-0">Visi</h6>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="text-muted">
                                {!! nl2br(e($about->vision)) !!}
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if($about->mission)
                <div class="col-md-6">
                    <div class="card shadow h-100">
                        <div class="card-header bg-success text-white">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-bullseye me-2"></i>
                                <h6 class="m-0">Misi</h6>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="text-muted">
                                {!! nl2br(e($about->mission)) !!}
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
            @endif

            <!-- Contact Information -->
            @if($about->contact_info)
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Kontak</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if($about->getContactInfo('address'))
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 40px; height: 40px;">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Alamat</h6>
                                    <p class="text-muted mb-0">{{ $about->getContactInfo('address') }}</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($about->getContactInfo('phone'))
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 40px; height: 40px;">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Telepon</h6>
                                    <p class="text-muted mb-0">{{ $about->getContactInfo('phone') }}</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($about->getContactInfo('email'))
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 40px; height: 40px;">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Email</h6>
                                    <p class="text-muted mb-0">{{ $about->getContactInfo('email') }}</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($about->getContactInfo('website'))
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 40px; height: 40px;">
                                    <i class="fas fa-globe"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Website</h6>
                                    <a href="{{ $about->getContactInfo('website') }}" 
                                       target="_blank" 
                                       class="text-decoration-none">
                                        {{ $about->getContactInfo('website') }}
                                        <i class="fas fa-external-link-alt ms-1 small"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Aksi Cepat</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.about.edit', $about) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit About
                        </a>
                        
                        @if(!$about->is_active)
                        <form action="{{ route('admin.about.activate', $about) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <button type="submit" 
                                    class="btn btn-success w-100"
                                    onclick="return confirm('Aktifkan about ini?')">
                                <i class="fas fa-check me-2"></i>Aktifkan
                            </button>
                        </form>
                        @endif

                        <a href="{{ route('about') }}" target="_blank" class="btn btn-info">
                            <i class="fas fa-external-link-alt me-2"></i>Lihat Publik
                        </a>

                        <form action="{{ route('admin.about.destroy', $about) }}" method="POST" class="mt-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="btn btn-danger w-100"
                                    onclick="return confirm('Yakin ingin menghapus? Data yang dihapus tidak dapat dikembalikan.')">
                                <i class="fas fa-trash me-2"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Statistik</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <i class="fas fa-calendar-plus text-primary fs-3"></i>
                                <p class="small text-muted mt-2 mb-1">Dibuat</p>
                                <p class="small mb-0"><strong>{{ $about->created_at->format('d M Y') }}</strong></p>
                                <p class="small text-muted">{{ $about->created_at->format('H:i') }}</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <i class="fas fa-calendar-check text-success fs-3"></i>
                            <p class="small text-muted mt-2 mb-1">Diupdate</p>
                            <p class="small mb-0"><strong>{{ $about->updated_at->format('d M Y') }}</strong></p>
                            <p class="small text-muted">{{ $about->updated_at->format('H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Summary -->
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Ringkasan Konten</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-4">
                            <i class="fas fa-{{ $about->vision ? 'check text-success' : 'times text-danger' }} fs-4"></i>
                            <p class="small text-muted mt-2 mb-0">Visi</p>
                        </div>
                        <div class="col-4">
                            <i class="fas fa-{{ $about->mission ? 'check text-success' : 'times text-danger' }} fs-4"></i>
                            <p class="small text-muted mt-2 mb-0">Misi</p>
                        </div>
                        <div class="col-4">
                            <i class="fas fa-{{ $about->image ? 'check text-success' : 'times text-danger' }} fs-4"></i>
                            <p class="small text-muted mt-2 mb-0">Gambar</p>
                        </div>
                    </div>

                    <hr class="my-3">

                    <div class="row text-center">
                        <div class="col-3">
                            <i class="fas fa-{{ $about->getContactInfo('address') ? 'check text-success' : 'times text-danger' }} fs-5"></i>
                            <p class="small text-muted mt-1 mb-0">Alamat</p>
                        </div>
                        <div class="col-3">
                            <i class="fas fa-{{ $about->getContactInfo('phone') ? 'check text-success' : 'times text-danger' }} fs-5"></i>
                            <p class="small text-muted mt-1 mb-0">Phone</p>
                        </div>
                        <div class="col-3">
                            <i class="fas fa-{{ $about->getContactInfo('email') ? 'check text-success' : 'times text-danger' }} fs-5"></i>
                            <p class="small text-muted mt-1 mb-0">Email</p>
                        </div>
                        <div class="col-3">
                            <i class="fas fa-{{ $about->getContactInfo('website') ? 'check text-success' : 'times text-danger' }} fs-5"></i>
                            <p class="small text-muted mt-1 mb-0">Web</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection