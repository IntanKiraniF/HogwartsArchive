@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="content-wrapper">
  <!-- Header Section -->
  <div class="hogwarts-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="welcome-section">
            <div class="d-flex align-items-center">
              <img src="{{ asset('images/harrypotter.png') }}" alt="Harry Potter Logo" class="hogwarts-logo me-3">
              <div>
                <h1 class="dashboard-title mb-0">Welcome to Hogwarts Admin Panel</h1>
                <p class="dashboard-subtitle mb-0">Manage your magical gallery with the power of wizardry ⚡</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <div class="container-fluid mt-4">
    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
      <div class="col-lg-3 col-md-6">
        <div class="hogwarts-stats-card">
          <div class="stats-icon">
            <i class="fas fa-newspaper"></i>
          </div>
          <div class="stats-content">
            <h3 class="stats-number">{{ $totalNews ?? 0 }}</h3>
            <p class="stats-label">Total News</p>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="hogwarts-stats-card">
          <div class="stats-icon">
            <i class="fas fa-images"></i>
          </div>
          <div class="stats-content">
            <h3 class="stats-number">{{ $totalGallery ?? 0 }}</h3>
            <p class="stats-label">Total Gallery</p>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="hogwarts-stats-card">
          <div class="stats-icon">
            <i class="fas fa-graduation-cap"></i>
          </div>
          <div class="stats-content">
            <h3 class="stats-number">{{ $totalJurusan ?? 0 }}</h3>
            <p class="stats-label">Total Jurusan</p>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="hogwarts-stats-card">
          <div class="stats-icon">
            <i class="fas fa-users"></i>
          </div>
          <div class="stats-content">
            <h3 class="stats-number">{{ Auth::user()->name ? 1 : 0 }}</h3>
            <p class="stats-label">Online Admin</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Analytics Section -->
    <div class="row g-4 mb-4">
      <div class="col-12">
        <div class="analytics-section">
          <h3 class="section-title">
            <i class="fas fa-chart-line me-2"></i>Upload Analytics
          </h3>
          
          <!-- Daily & Monthly Stats -->
          <div class="row g-3 mb-4">
            <div class="col-lg-6">
              <div class="analytics-card">
                <div class="analytics-header">
                  <i class="fas fa-calendar-day"></i>
                  <h5>Today's Upload</h5>
                </div>
                <div class="analytics-body">
                  <div class="analytics-item">
                    <span class="item-label">News</span>
                    <span class="item-value">{{ $todayNews ?? 0 }}</span>
                  </div>
                  <div class="analytics-item">
                    <span class="item-label">Gallery</span>
                    <span class="item-value">{{ $todayGallery ?? 0 }}</span>
                  </div>
                  <div class="analytics-item">
                    <span class="item-label">Jurusan</span>
                    <span class="item-value">{{ $todayJurusan ?? 0 }}</span>
                  </div>
                  <div class="analytics-total">
                    <span class="total-label">Total Today</span>
                    <span class="total-value">{{ ($todayNews ?? 0) + ($todayGallery ?? 0) + ($todayJurusan ?? 0) }}</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-6">
              <div class="analytics-card">
                <div class="analytics-header">
                  <i class="fas fa-calendar-alt"></i>
                  <h5>This Month's Upload</h5>
                </div>
                <div class="analytics-body">
                  <div class="analytics-item">
                    <span class="item-label">News</span>
                    <span class="item-value">{{ $monthNews ?? 0 }}</span>
                  </div>
                  <div class="analytics-item">
                    <span class="item-label">Gallery</span>
                    <span class="item-value">{{ $monthGallery ?? 0 }}</span>
                  </div>
                  <div class="analytics-item">
                    <span class="item-label">Jurusan</span>
                    <span class="item-value">{{ $monthJurusan ?? 0 }}</span>
                  </div>
                  <div class="analytics-total">
                    <span class="total-label">Total This Month</span>
                    <span class="total-value">{{ ($monthNews ?? 0) + ($monthGallery ?? 0) + ($monthJurusan ?? 0) }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Chart Section -->
          <div class="row">
            <div class="col-12">
              <div class="chart-card">
                <div class="chart-header">
                  <h5><i class="fas fa-chart-bar me-2"></i>Monthly Upload Trends (Last 6 Months)</h5>
                </div>
                <div class="chart-body">
                  <canvas id="uploadChart"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Management Cards -->
    <div class="row g-4">
      <div class="col-lg-4 col-md-6">
        <div class="hogwarts-management-card">
          <div class="card-header-custom">
            <div class="card-icon">
              <i class="fas fa-newspaper"></i>
            </div>
            <h4>News Management</h4>
          </div>
          <div class="card-body-custom">
            <p>Create, edit, and manage school news and announcements.</p>
            <div class="card-actions">
              <a href="{{ route('admin.news.index') }}" class="btn hogwarts-btn">
                <i class="fas fa-edit me-2"></i>Manage News
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="hogwarts-management-card">
          <div class="card-header-custom">
            <div class="card-icon">
              <i class="fas fa-images"></i>
            </div>
            <h4>Gallery Management</h4>
          </div>
          <div class="card-body-custom">
            <p>Upload and organize magical memories in the gallery.</p>
            <div class="card-actions">
              <a href="{{ route('admin.galleries.index') }}" class="btn hogwarts-btn">
                <i class="fas fa-upload me-2"></i>Manage Gallery
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="hogwarts-management-card">
          <div class="card-header-custom">
            <div class="card-icon">
              <i class="fas fa-graduation-cap"></i>
            </div>
            <h4>Jurusan Management</h4>
          </div>
          <div class="card-body-custom">
            <p>Organize and manage academic departments.</p>
            <div class="card-actions">
              <a href="{{ route('admin.jurusan.index') }}" class="btn hogwarts-btn">
                <i class="fas fa-cog me-2"></i>Manage Jurusan
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Latest Posts Section -->
    <div class="row g-4 mt-4">
      <div class="col-lg-8 col-md-12">
        <div class="hogwarts-management-card">
          <div class="card-header-custom d-flex justify-content-between align-items-center">
            <h4>Latest Posts</h4>
            <div class="card-actions">
              <a href="{{ route('admin.post.create') }}" class="btn hogwarts-btn">
                <i class="fas fa-plus-circle me-2"></i>Add Post
              </a>
            </div>
          </div>
          <div class="card-body-custom">
            @if(isset($latestNews) && $latestNews->count())
              <ul class="list-unstyled mb-0">
                @foreach($latestNews as $item)
                  <li class="mb-3 d-flex justify-content-between align-items-start">
                    <div>
                      <div class="fw-semibold text-warning">{{ $item->title }}</div>
                      <small class="text-muted">{{ $item->created_at->format('d M Y') }}</small>
                    </div>
                    <div class="d-flex gap-2">
                      <a href="{{ route('news.show', $item->id) }}" target="_blank" class="btn btn-sm btn-outline-light" title="View">
                        <i class="fas fa-eye"></i>
                      </a>
                      <a href="{{ route('admin.post.edit', $item->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                        <i class="fas fa-edit"></i>
                      </a>
                    </div>
                  </li>
                @endforeach
              </ul>
            @else
              <p class="text-muted mb-0">Belum ada post/news. Klik "Add Post" untuk membuat yang pertama.</p>
            @endif
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-5">
      <div class="col-12">
        <div class="quick-actions-section">
          <h3 class="section-title">
            <i class="fas fa-magic me-2"></i>Quick Actions
          </h3>
          <div class="row g-3">
            <div class="col-lg-2 col-md-4 col-sm-6">
              <a href="{{ route('admin.news.create') }}" class="quick-action-btn">
                <i class="fas fa-plus"></i>
                <span>Add News</span>
              </a>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
              <a href="{{ route('admin.galleries.create') }}" class="quick-action-btn">
                <i class="fas fa-camera"></i>
                <span>Add Photo</span>
              </a>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
              <a href="{{ route('admin.jurusan.create') }}" class="quick-action-btn">
                <i class="fas fa-plus-circle"></i>
                <span>Add Jurusan</span>
              </a>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
              <a href="{{ url('/') }}" target="_blank" class="quick-action-btn">
                <i class="fas fa-eye"></i>
                <span>View Site</span>
              </a>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
              <a href="#" class="quick-action-btn" onclick="event.preventDefault(); document.querySelector('.analytics-section').scrollIntoView({behavior: 'smooth'});">
                <i class="fas fa-chart-line"></i>
                <span>Analytics</span>
              </a>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
              <a href="#" class="quick-action-btn">
                <i class="fas fa-cogs"></i>
                <span>Settings</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<script>
// Data untuk chart - ini nanti diganti dengan data dari controller
const monthlyData = {
    labels: @json($chartLabels ?? (['Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov']),
    datasets: [{
        label: 'News',
        data: @json($chartNews ?? [12, 19, 15, 25, 22, 18]),
        borderColor: 'rgba(245, 213, 71, 1)',
        backgroundColor: 'rgba(245, 213, 71, 0.1)',
        borderWidth: 2,
        tension: 0.4
    },
    {
        label: 'Gallery',
        data: @json($chartGallery ?? [15, 23, 18, 30, 28, 25]),
        borderColor: 'rgba(245, 213, 71, 0.7)',
        backgroundColor: 'rgba(245, 213, 71, 0.05)',
        borderWidth: 2,
        tension: 0.4
    },
    {
        label: 'Jurusan',
        data: @json($chartJurusan ?? [5, 8, 6, 10, 9, 7]),
        borderColor: 'rgba(245, 213, 71, 0.4)',
        backgroundColor: 'rgba(245, 213, 71, 0.02)',
        borderWidth: 2,
        tension: 0.4
    }]
};

// Initialize Chart
const ctx = document.getElementById('uploadChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: monthlyData,
    options: {
        responsive: true,
        maintainAspectRatio: true,
        aspectRatio: 2.5,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: {
                    color: '#f5d547',
                    font: {
                        size: 12,
                        family: 'Poppins'
                    },
                    padding: 15,
                    usePointStyle: true
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                titleColor: '#f5d547',
                bodyColor: '#fff',
                borderColor: '#f5d547',
                borderWidth: 1,
                padding: 12,
                displayColors: true,
                callbacks: {
                    label: function(context) {
                        return context.dataset.label + ': ' + context.parsed.y + ' uploads';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(245, 213, 71, 0.1)',
                    drawBorder: false
                },
                ticks: {
                    color: '#f5d547',
                    font: {
                        size: 11
                    },
                    stepSize: 5
                }
            },
            x: {
                grid: {
                    color: 'rgba(245, 213, 71, 0.05)',
                    drawBorder: false
                },
                ticks: {
                    color: '#f5d547',
                    font: {
                        size: 11
                    }
                }
            }
        },
        interaction: {
            intersect: false,
            mode: 'index'
        }
    }
});
</script>

<style>
/* Import Font Google */
@import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap');

/* Color Variables - Simple Theme */
:root {
  --primary-gold: #f5d547;
  --dark-gold: #a38c20;
  --deep-black: #0c0c0c;
  --dark-gray: #1c1c1c;
  --light-text: #f5f5f5;
}

body {
  background: linear-gradient(135deg, var(--deep-black) 0%, var(--dark-gray) 50%, var(--deep-black) 100%);
  font-family: 'Poppins', sans-serif;
  color: var(--light-text);
  min-height: 100vh;
}

.content-wrapper {
  background: 
    linear-gradient(
      135deg,
      rgba(12, 12, 12, 0.9) 0%,
      rgba(28, 28, 28, 0.9) 50%,
      rgba(12, 12, 12, 0.9) 100%
    );
  min-height: 100vh;
  position: relative;
}

.content-wrapper::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image: 
    radial-gradient(2px 2px at 20px 30px, rgba(245, 213, 71, 0.05), transparent),
    radial-gradient(1px 1px at 90px 40px, rgba(255, 255, 255, 0.03), transparent);
  background-repeat: repeat;
  background-size: 150px 150px;
  z-index: 0;
  pointer-events: none;
}

.container-fluid {
  position: relative;
  z-index: 1;
}

/* Header Section */
.hogwarts-header {
  background: rgba(0, 0, 0, 0.7);
  backdrop-filter: blur(10px);
  border-bottom: 2px solid rgba(245, 213, 71, 0.3);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
  padding: 20px 0;
  margin-bottom: 0;
}

.welcome-section {
  background: rgba(245, 213, 71, 0.05);
  border-radius: 12px;
  padding: 25px;
  border-left: 4px solid var(--primary-gold);
  transition: all 0.3s ease;
}

.welcome-section:hover {
  background: rgba(245, 213, 71, 0.08);
  box-shadow: 0 5px 20px rgba(245, 213, 71, 0.2);
}

.hogwarts-logo {
  width: 60px;
  height: 60px;
  filter: drop-shadow(0 0 10px rgba(245, 213, 71, 0.5));
  animation: float 3s ease-in-out infinite;
}

@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-5px); }
}

.dashboard-title {
  font-family: 'Cinzel', serif;
  font-weight: 700;
  font-size: 2.5rem;
  color: var(--primary-gold);
  text-shadow: 0 0 20px rgba(245, 213, 71, 0.3);
  margin: 0;
}

.dashboard-subtitle {
  font-style: italic;
  color: rgba(245, 213, 71, 0.8);
  font-size: 1.1rem;
  margin-top: 5px;
}

/* Statistics Cards */
.hogwarts-stats-card {
  background: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  padding: 25px 20px;
  border: 1px solid rgba(245, 213, 71, 0.2);
  position: relative;
  overflow: hidden;
  transition: all 0.3s ease;
  box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
}

.hogwarts-stats-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(245, 213, 71, 0.1), transparent);
  transition: left 0.6s;
}

.hogwarts-stats-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 30px rgba(245, 213, 71, 0.2);
  border-color: rgba(245, 213, 71, 0.4);
}

.hogwarts-stats-card:hover::before {
  left: 100%;
}

.stats-icon {
  font-size: 2.5rem;
  text-align: center;
  margin-bottom: 15px;
  color: var(--primary-gold);
  opacity: 0.9;
}

.stats-content {
  text-align: center;
}

.stats-number {
  font-family: 'Cinzel', serif;
  font-size: 2.5rem;
  font-weight: 700;
  color: var(--primary-gold);
  margin-bottom: 5px;
  text-shadow: 0 0 15px rgba(245, 213, 71, 0.3);
}

.stats-label {
  font-size: 1rem;
  color: rgba(245, 245, 245, 0.8);
  margin: 0;
  text-transform: uppercase;
  letter-spacing: 1px;
  font-weight: 500;
}

/* Analytics Section */
.analytics-section {
  background: rgba(255, 255, 255, 0.03);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  padding: 30px;
  border: 1px solid rgba(245, 213, 71, 0.2);
  margin-bottom: 20px;
}

.analytics-card {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(245, 213, 71, 0.2);
  border-radius: 12px;
  overflow: hidden;
  transition: all 0.3s ease;
}

.analytics-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(245, 213, 71, 0.15);
  border-color: rgba(245, 213, 71, 0.3);
}

.analytics-header {
  background: rgba(245, 213, 71, 0.1);
  padding: 15px 20px;
  border-bottom: 1px solid rgba(245, 213, 71, 0.2);
  display: flex;
  align-items: center;
  gap: 10px;
}

.analytics-header i {
  color: var(--primary-gold);
  font-size: 1.3rem;
}

.analytics-header h5 {
  margin: 0;
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
  font-size: 1.1rem;
  font-weight: 600;
}

.analytics-body {
  padding: 20px;
}

.analytics-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 0;
  border-bottom: 1px solid rgba(245, 213, 71, 0.1);
}

.analytics-item:last-of-type {
  border-bottom: none;
  margin-bottom: 15px;
}

.item-label {
  color: rgba(245, 245, 245, 0.8);
  font-size: 0.95rem;
  font-weight: 500;
}

.item-value {
  color: var(--primary-gold);
  font-size: 1.1rem;
  font-weight: 600;
  font-family: 'Cinzel', serif;
}

.analytics-total {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 0 0 0;
  border-top: 2px solid rgba(245, 213, 71, 0.3);
  margin-top: 10px;
}

.total-label {
  color: var(--primary-gold);
  font-size: 1rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.total-value {
  color: var(--primary-gold);
  font-size: 1.5rem;
  font-weight: 700;
  font-family: 'Cinzel', serif;
  text-shadow: 0 0 10px rgba(245, 213, 71, 0.3);
}

/* Chart Card */
.chart-card {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(245, 213, 71, 0.2);
  border-radius: 12px;
  overflow: hidden;
}

.chart-header {
  background: rgba(245, 213, 71, 0.1);
  padding: 15px 20px;
  border-bottom: 1px solid rgba(245, 213, 71, 0.2);
}

.chart-header h5 {
  margin: 0;
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
  font-size: 1.1rem;
  font-weight: 600;
  display: flex;
  align-items: center;
}

.chart-body {
  padding: 20px;
  background: rgba(0, 0, 0, 0.2);
}

/* Management Cards */
.hogwarts-management-card {
  background: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  border: 1px solid rgba(245, 213, 71, 0.2);
  overflow: hidden;
  position: relative;
  transition: all 0.3s ease;
  box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
  height: 280px;
}

.hogwarts-management-card:hover {
  transform: translateY(-5px);
  border-color: rgba(245, 213, 71, 0.4);
  box-shadow: 0 10px 30px rgba(245, 213, 71, 0.2);
}

.card-header-custom {
  padding: 20px 25px;
  border-bottom: 1px solid rgba(245, 213, 71, 0.1);
}

.card-icon {
  width: 50px;
  height: 50px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
  color: var(--primary-gold);
  background: rgba(245, 213, 71, 0.1);
  border: 1px solid rgba(245, 213, 71, 0.3);
  margin-bottom: 15px;
  transition: all 0.3s ease;
}

.hogwarts-management-card:hover .card-icon {
  transform: scale(1.1);
  background: rgba(245, 213, 71, 0.15);
}

.card-header-custom h4 {
  font-family: 'Cinzel', serif;
  color: var(--primary-gold);
  margin: 0;
  font-size: 1.4rem;
  font-weight: 600;
}

.card-body-custom {
  padding: 20px 25px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  height: calc(100% - 105px);
}

.card-body-custom p {
  color: #ffffff;
  line-height: 1.6;
  margin-bottom: 20px;
  font-size: 0.95rem;
}

.hogwarts-btn {
  padding: 12px 24px;
  border-radius: 25px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s ease;
  border: 2px solid var(--primary-gold);
  font-family: 'Cinzel', serif;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  font-size: 0.85rem;
  display: inline-flex;
  align-items: center;
  background: var(--primary-gold);
  color: #111111;
}

.hogwarts-btn:hover {
  background: var(--dark-gold);
  color: #ffffff;
  border-color: var(--dark-gold);
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(245, 213, 71, 0.3);
}

/* Quick Actions */
.quick-actions-section {
  background: rgba(255, 255, 255, 0.03);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  padding: 30px;
  border: 1px solid rgba(245, 213, 71, 0.2);
}

.section-title {
  font-family: 'Cinzel', serif;
  color: var(--primary-gold);
  text-align: center;
  margin-bottom: 30px;
  font-size: 1.8rem;
  text-shadow: 0 0 15px rgba(245, 213, 71, 0.3);
}

.quick-action-btn {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 20px;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(245, 213, 71, 0.2);
  border-radius: 12px;
  text-decoration: none;
  color: rgba(245, 245, 220, 0.8);
  transition: all 0.3s ease;
  height: 100px;
}

.quick-action-btn:hover {
  border-color: var(--primary-gold);
  color: var(--primary-gold);
  background: rgba(245, 213, 71, 0.1);
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(245, 213, 71, 0.2);
}

.quick-action-btn i {
  font-size: 1.8rem;
  margin-bottom: 8px;
  transition: all 0.3s ease;
}

.quick-action-btn:hover i {
  transform: scale(1.1);
}

.quick-action-btn span {
  font-size: 0.9rem;
  font-weight: 600;
  text-align: center;
  font-family: 'Poppins', sans-serif;
}

/* Responsive */
@media (max-width: 768px) {
  .dashboard-title { font-size: 2rem; }
  
  .stats-number { font-size: 2rem; }
  
  .hogwarts-management-card { 
    height: auto; 
    margin-bottom: 20px;
  }
  
  .quick-action-btn { height: 80px; }
  
  .card-body-custom { height: auto; }
  
  .analytics-section { padding: 20px; }
  
  .chart-body canvas {
    max-height: 300px;
  }
}

/* Animations */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.hogwarts-stats-card,
.hogwarts-management-card,
.analytics-section,
.quick-actions-section {
  animation: fadeIn 0.6s ease-out;
}

.hogwarts-stats-card:nth-child(1) { animation-delay: 0.1s; }
.hogwarts-stats-card:nth-child(2) { animation-delay: 0.2s; }
.hogwarts-stats-card:nth-child(3) { animation-delay: 0.3s; }
.hogwarts-stats-card:nth-child(4) { animation-delay: 0.4s; }
</style>

@endsection