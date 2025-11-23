@extends('layouts.admin')

@section('title', ' | Analytics')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1 text-warning">Interaction Analytics</h2>
            <p class="text-muted mb-0">Ringkasan like, comment, dan share untuk bulan ini.</p>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="hogwarts-stats-card">
                <div class="stats-icon"><i class="fas fa-heart"></i></div>
                <div class="stats-content">
                    <h3 class="stats-number">{{ $stats['likes_this_month'] ?? 0 }}</h3>
                    <p class="stats-label">Likes This Month</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="hogwarts-stats-card">
                <div class="stats-icon"><i class="fas fa-comments"></i></div>
                <div class="stats-content">
                    <h3 class="stats-number">{{ $stats['comments_this_month'] ?? 0 }}</h3>
                    <p class="stats-label">Comments This Month</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="hogwarts-stats-card">
                <div class="stats-icon"><i class="fas fa-share-alt"></i></div>
                <div class="stats-content">
                    <h3 class="stats-number">{{ $stats['shares_this_month'] ?? 0 }}</h3>
                    <p class="stats-label">Shares This Month</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart --}}
    <div class="hogwarts-management-card mb-4">
        <div class="card-header-custom">
            <h4 class="mb-0 text-warning"><i class="fas fa-chart-line me-2"></i>Daily Interactions (This Month)</h4>
        </div>
        <div class="card-body-custom">
            <canvas id="interactionChart"></canvas>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    const labels = @json($labels ?? []);
    const likesData = @json($likesDaily ?? []);
    const commentsData = @json($commentsDaily ?? []);
    const sharesData = @json($sharesDaily ?? []);

    const ctx = document.getElementById('interactionChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Likes',
                    data: likesData,
                    borderColor: 'rgba(245, 213, 71, 1)',
                    backgroundColor: 'rgba(245, 213, 71, 0.15)',
                    borderWidth: 2,
                    tension: 0.3,
                },
                {
                    label: 'Comments',
                    data: commentsData,
                    borderColor: 'rgba(56, 189, 248, 1)',
                    backgroundColor: 'rgba(56, 189, 248, 0.15)',
                    borderWidth: 2,
                    tension: 0.3,
                },
                {
                    label: 'Shares',
                    data: sharesData,
                    borderColor: 'rgba(34, 197, 94, 1)',
                    backgroundColor: 'rgba(34, 197, 94, 0.15)',
                    borderWidth: 2,
                    tension: 0.3,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            aspectRatio: 2.2,
            plugins: {
                legend: {
                    labels: {
                        color: '#f5d547',
                    },
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#f5d547',
                    bodyColor: '#fff',
                },
            },
            scales: {
                x: {
                    ticks: {
                        color: '#f5d547',
                    },
                    grid: {
                        color: 'rgba(245, 213, 71, 0.1)',
                    },
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#f5d547',
                        stepSize: 1,
                    },
                    grid: {
                        color: 'rgba(245, 213, 71, 0.1)',
                    },
                },
            },
        },
    });
</script>
@endpush
@endsection
