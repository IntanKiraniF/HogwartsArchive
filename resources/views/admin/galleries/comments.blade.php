@extends('layouts.admin')

@section('title', ' | Comment Management')

@section('content')
<style>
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

    .gallery-table-card {
        background: rgba(0, 0, 0, 0.85);
        border-radius: 18px;
        border: 1px solid rgba(245, 213, 71, 0.3);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.7);
        margin-top: 20px;
    }

    .gallery-table-card .card-header {
        border-bottom-color: rgba(245, 213, 71, 0.25);
        background: rgba(245, 213, 71, 0.08);
        color: #f5d547;
        font-family: 'Cinzel', serif;
        font-weight: 600;
    }

    .gallery-table-card .card-body {
        padding: 1.5rem 1.75rem;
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
        color: #222222; /* dark text so columns like Gallery/Name/Comment/Status/Date/Actions are easy to read */
    }

    .table-dark-gallery tbody tr {
        background-color: rgba(0, 0, 0, 0.6);
        border-color: rgba(245, 213, 71, 0.08);
    }

    .table-dark-gallery tbody tr:hover {
        background-color: rgba(245, 213, 71, 0.06);
    }
</style>

<div class="container-fluid gallery-admin-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1 gallery-page-title">Gallery Comments</h2>
            <p class="gallery-subtitle mb-0">Manajemen komentar untuk semua foto gallery.</p>
        </div>
    </div>

    {{-- Stats Row --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="hogwarts-stats-card">
                <div class="stats-icon"><i class="fas fa-comments"></i></div>
                <div class="stats-content">
                    <h3 class="stats-number">{{ $stats['total'] ?? 0 }}</h3>
                    <p class="stats-label">Total Comments</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="hogwarts-stats-card">
                <div class="stats-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stats-content">
                    <h3 class="stats-number">{{ $stats['approved'] ?? 0 }}</h3>
                    <p class="stats-label">Approved</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="hogwarts-stats-card">
                <div class="stats-icon"><i class="fas fa-hourglass-half"></i></div>
                <div class="stats-content">
                    <h3 class="stats-number">{{ $stats['pending'] ?? 0 }}</h3>
                    <p class="stats-label">Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="hogwarts-stats-card">
                <div class="stats-icon"><i class="fas fa-ban"></i></div>
                <div class="stats-content">
                    <h3 class="stats-number">{{ $stats['rejected'] ?? 0 }}</h3>
                    <p class="stats-label">Rejected</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Search --}}
    <div class="card gallery-table-card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-filter me-2"></i>Filter Comments</h4>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label text-light">Status</label>
                    <select name="status" class="form-select bg-dark text-light border-warning">
                        <option value="">All</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label text-light">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-dark text-light border-warning" placeholder="Cari nama, email, atau isi komentar...">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-warning me-2"><i class="fas fa-search me-1"></i>Filter</button>
                    <a href="{{ route('admin.galleries.comments') }}" class="btn btn-outline-light"><i class="fas fa-undo me-1"></i>Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Comments Table --}}
    <div class="card gallery-table-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-comments me-2"></i>All Comments</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-dark-gallery align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Gallery</th>
                            <th>Name</th>
                            <th>Comment</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($comments as $index => $comment)
                            <tr>
                                <td>{{ $comments->firstItem() + $index }}</td>
                                <td>{{ optional($comment->gallery)->title ?? 'Unknown' }}</td>
                                <td>{{ $comment->name }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($comment->comment, 80) }}</td>
                                <td>
                                    @if($comment->status === 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($comment->status === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @else
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </td>
                                <td>{{ $comment->created_at->format('d M Y H:i') }}</td>
                                <td class="text-center">
                                    @if($comment->status !== 'approved')
                                        <button type="button" class="btn btn-sm btn-success me-1" onclick="approveComment({{ $comment->id }})">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteComment({{ $comment->id }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada komentar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $comments->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    async function approveComment(id) {
        if (!confirm('Setujui komentar ini?')) return;

        try {
            const response = await fetch(`{{ url('admin/galleries/comments') }}/${id}/approve`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
            });

            const data = await response.json();
            alert(data.message || 'Komentar disetujui');
            window.location.reload();
        } catch (error) {
            console.error(error);
            alert('Gagal menyetujui komentar');
        }
    }

    async function deleteComment(id) {
        if (!confirm('Hapus komentar ini?')) return;

        try {
            const response = await fetch(`{{ url('admin/galleries/comments') }}/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
            });

            const data = await response.json();
            alert(data.message || 'Komentar dihapus');
            window.location.reload();
        } catch (error) {
            console.error(error);
            alert('Gagal menghapus komentar');
        }
    }
</script>
@endpush
@endsection
