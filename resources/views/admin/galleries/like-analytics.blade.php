@extends('layouts.admin')

@section('title', ' | Like Analytics')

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
            <h2 class="mb-1 gallery-page-title">Like Analytics</h2>
            <p class="gallery-subtitle mb-0">Statistik dan aktivitas like pada gallery.</p>
        </div>
    </div>

    {{-- Stats Row --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="hogwarts-stats-card">
                <div class="stats-icon"><i class="fas fa-heart"></i></div>
                <div class="stats-content">
                    <h3 class="stats-number">{{ $stats['total_likes'] ?? 0 }}</h3>
                    <p class="stats-label">Total Likes</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="hogwarts-stats-card">
                <div class="stats-icon"><i class="fas fa-calendar-day"></i></div>
                <div class="stats-content">
                    <h3 class="stats-number">{{ $stats['today_likes'] ?? 0 }}</h3>
                    <p class="stats-label">Likes Today</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="hogwarts-stats-card">
                <div class="stats-icon"><i class="fas fa-calendar-week"></i></div>
                <div class="stats-content">
                    <h3 class="stats-number">{{ $stats['this_week'] ?? 0 }}</h3>
                    <p class="stats-label">This Week</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="hogwarts-stats-card">
                <div class="stats-icon"><i class="fas fa-calendar-alt"></i></div>
                <div class="stats-content">
                    <h3 class="stats-number">{{ $stats['this_month'] ?? 0 }}</h3>
                    <p class="stats-label">This Month</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Most Liked Galleries --}}
    <div class="card gallery-table-card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-fire me-2"></i>Most Liked Galleries</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-dark-gallery align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Gallery</th>
                            <th>Likes</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mostLikedGalleries as $index => $gallery)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $gallery->title ?? 'Untitled' }}</td>
                                <td>{{ $gallery->likes_count }}</td>
                                <td>{{ optional($gallery->created_at)->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada likes.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Recent Likes --}}
    <div class="card gallery-table-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-history me-2"></i>Recent Likes</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-dark-gallery align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Gallery</th>
                            <th>User / Guest</th>
                            <th>IP Address</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentLikes as $index => $like)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ optional($like->gallery)->title ?? 'Unknown' }}</td>
                                <td>{{ $like->user_identifier ?? 'Guest' }}</td>
                                <td>{{ $like->ip_address }}</td>
                                <td>{{ optional($like->created_at)->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada aktivitas like.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
