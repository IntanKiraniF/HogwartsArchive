@extends('layouts.app')
@section('title', '| Kelola Posts - Admin')
@section('content')

<!-- NAVBAR -->
<nav class="hp-navbar">
  <div class="container d-flex justify-content-between align-items-center">
    <a href="{{ route('home') }}" class="hp-logo">
      <img src="{{ asset('images/harrypotter.png') }}" alt="Logo Hogwarts" class="logo-img">
    </a>
    <ul class="hp-menu d-flex list-unstyled mb-0">
      <li><a href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
      <li><a href="{{ route('admin.news.index') }}">Kelola News</a></li>
      <li><a href="{{ route('admin.galleries.index') }}">Kelola Gallery</a></li>
      <li><a href="{{ route('admin.categories.index') }}">Categories</a></li>
    </ul>
    <div class="hp-admin-profile d-flex align-items-center">
      <span class="text-light me-3">Admin Panel</span>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-magical btn-logout">
          <i class="bi bi-box-arrow-right"></i> Logout
        </button>
      </form>
    </div>
  </div>
</nav>

<!-- HERO HEADER - Tema HP -->
<div class="hp-admin-hero">
    <div class="hp-hero-overlay"></div>
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-content">
                    <h1 class="hero-title">Kelola Hogwarts Posts</h1>
                    <p class="hero-subtitle">Kelola semua postingan artikel untuk komunitas Hogwarts. Tambah, edit, dan hapus postingan dengan mudah melalui panel admin ini.</p>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-image text-center">
                    <img src="{{ asset('images/harrypotter.png') }}" alt="Hogwarts Posts" class="img-fluid news-admin-photo">
                    <div class="magical-sparkles">
                        <div class="sparkle sparkle-1"></div>
                        <div class="sparkle sparkle-2"></div>
                        <div class="sparkle sparkle-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="hp-admin-wrapper">
  <div class="container">

    <!-- Action Bar -->
    <div class="hp-action-bar d-flex justify-content-between align-items-center mb-4">
      <div class="hp-stats">
        <span class="stat-item">
          <i class="bi bi-journal-text me-2"></i>
          Total Posts: <strong>{{ isset($posts) ? $posts->total() : 0 }}</strong>
        </span>
      </div>
      <a href="{{ route('admin.posts.create') }}" class="btn-magical btn-create">
        <i class="bi bi-plus-circle me-2"></i>
        Tambah Post Baru
      </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="alert hp-alert">
      <i class="bi bi-check-circle me-2"></i>
      {{ session('success') }}
    </div>
    @endif

    <!-- Posts Management Table -->
    <div class="hp-admin-card">
      <div class="card-header">
        <h5 class="mb-0">
          <i class="bi bi-list-ul me-2"></i>
          Manajemen Posts
        </h5>
      </div>
      <div class="card-body p-0">
        @if(isset($posts) && $posts->count() > 0)
        <div class="table-responsive">
          <table class="table hp-admin-table mb-0">
            <thead>
              <tr>
                <th width="60">#</th>
                <th>Judul</th>
                <th width="150">Gambar</th>
                <th width="150">Kategori</th>
                <th width="200">Excerpt</th>
                <th width="120">Tanggal Dibuat</th>
                <th width="180">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($posts as $index => $post)
              <tr>
                <td>{{ $posts->firstItem() + $index }}</td>
                <td>
                  <strong class="text-warning">{{ Str::limit($post->title, 40) }}</strong>
                </td>
                <td>
                  @if($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" 
                         class="img-thumbnail hp-news-thumb" 
                         alt="{{ $post->title }}">
                  @else
                    <div class="no-image-placeholder">
                      <i class="bi bi-image"></i>
                    </div>
                  @endif
                </td>
                <td>
                  <span class="badge bg-info">
                    {{ $post->category->name ?? 'Uncategorized' }}
                  </span>
                </td>
                <td>
                  <small class="text-muted">
                    {{ Str::limit($post->excerpt ?? strip_tags($post->content), 60) }}
                  </small>
                </td>
                <td>
                  <small class="text-info">
                    {{ $post->created_at->format('d M Y') }}
                  </small>
                </td>
                <td>
                  <div class="btn-group" role="group">
                    <a href="{{ route('post.show', $post->id) }}" 
                       class="btn btn-sm btn-info" 
                       target="_blank"
                       title="Lihat Publik">
                      <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('admin.posts.edit', $post->id) }}" 
                       class="btn btn-sm btn-warning" 
                       title="Edit">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form method="POST" 
                          action="{{ route('admin.posts.destroy', $post->id) }}" 
                          class="d-inline"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus post ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" 
                              class="btn btn-sm btn-danger" 
                              title="Hapus">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        @else
        <div class="text-center py-5">
          <i class="bi bi-journal-x display-1 text-muted mb-4"></i>
          <h4 class="text-light mb-3">Belum Ada Post</h4>
          <p class="text-muted mb-4">Mulai dengan membuat post pertama Anda</p>
          <a href="{{ route('admin.posts.create') }}" class="btn-magical btn-create">
            <i class="bi bi-plus-circle me-2"></i>
            Buat Post Pertama
          </a>
        </div>
        @endif
      </div>
    </div>

    <!-- Pagination -->
    @if(isset($posts) && $posts->hasPages())
    <div class="hp-pagination-wrapper d-flex justify-content-center mt-4">
      {{ $posts->links('pagination::bootstrap-4') }}
    </div>
    @endif

  </div>
</div>

<style>
/* Import Fonts */
@import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap');

/* CSS Variables */
:root {
  --primary-gold: #f5d547;
  --dark-gold: #a38c20;
  --deep-black: #0c0c0c;
  --dark-gray: #1c1c1c;
  --medium-gray: #2d2d2d;
  --light-text: #f5f5f5;
  --magical-purple: #6a4c93;
  --forest-green: #2d5016;
}

/* Reset dan Base */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Poppins', sans-serif;
  background: var(--deep-black);
  color: var(--light-text);
  overflow-x: hidden;
}

/* NAVBAR STYLES */
.hp-navbar {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  background: rgba(0, 0, 0, 0.95);
  backdrop-filter: blur(10px);
  padding: 15px 0;
  z-index: 1000;
  transition: all 0.3s ease;
  border-bottom: 1px solid rgba(245, 213, 71, 0.2);
}

.hp-logo img {
  height: 50px;
  transition: transform 0.3s ease;
}

.hp-logo:hover img {
  transform: scale(1.05);
}

.hp-menu {
  display: flex;
  gap: 2rem;
  margin: 0;
  align-items: center;
}

.hp-menu li a {
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
  text-decoration: none;
  font-size: 1.1rem;
  font-weight: 500;
  padding: 8px 0;
  position: relative;
  transition: all 0.3s ease;
}

.hp-menu li a::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: 0;
  height: 2px;
  width: 0%;
  background: linear-gradient(45deg, var(--primary-gold), var(--magical-purple));
  transition: width 0.3s ease;
}

.hp-menu li a:hover::after,
.hp-menu li a.active::after {
  width: 100%;
}

.hp-menu li a:hover,
.hp-menu li a.active {
  color: #fff;
}

/* ADMIN HERO HEADER */
.hp-admin-hero {
  background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 50%, #16213e 100%);
  padding: 120px 0 80px;
  position: relative;
  overflow: hidden;
  min-height: 60vh;
  display: flex;
  align-items: center;
}

.hp-hero-overlay {
  position: absolute;
  inset: 0;
  background: 
    radial-gradient(circle at 20% 80%, rgba(106, 76, 147, 0.3) 0%, transparent 50%),
    radial-gradient(circle at 80% 20%, rgba(45, 80, 22, 0.3) 0%, transparent 50%),
    linear-gradient(135deg, rgba(0, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.2) 100%);
  z-index: 1;
}

.hp-admin-hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image: 
    radial-gradient(2px 2px at 20px 30px, rgba(245, 213, 71, 0.3), transparent),
    radial-gradient(2px 2px at 40px 70px, rgba(255, 255, 255, 0.2), transparent),
    radial-gradient(1px 1px at 90px 40px, rgba(106, 76, 147, 0.4), transparent);
  background-repeat: repeat;
  background-size: 150px 150px;
  animation: sparkleMove 10s linear infinite;
  z-index: 2;
}

@keyframes sparkleMove {
  0% { transform: translateX(0) translateY(0); }
  100% { transform: translateX(-150px) translateY(-150px); }
}

.hp-admin-hero .container,
.hp-admin-hero .row,
.hp-admin-hero .col-lg-7,
.hp-admin-hero .col-lg-5 {
  position: relative;
  z-index: 3;
}

.hero-content {
  padding-right: 2rem;
}

.hero-title {
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
  font-size: clamp(2rem, 4vw, 3rem);
  font-weight: 700;
  margin-bottom: 1.5rem;
  text-shadow: 
    0 0 20px rgba(245, 213, 71, 0.5),
    2px 2px 4px rgba(0, 0, 0, 0.8);
  animation: titleGlow 3s ease-in-out infinite alternate;
}

@keyframes titleGlow {
  0% { 
    text-shadow: 
      0 0 20px rgba(245, 213, 71, 0.5),
      2px 2px 4px rgba(0, 0, 0, 0.8);
  }
  100% { 
    text-shadow: 
      0 0 30px rgba(245, 213, 71, 0.8),
      2px 2px 4px rgba(0, 0, 0, 0.8);
  }
}

.hero-subtitle {
  color: rgba(255, 255, 255, 0.9);
  font-size: 1.1rem;
  line-height: 1.6;
  margin-bottom: 0;
}

.hero-image {
  position: relative;
}

.news-admin-photo {
  width: 100%;
  max-width: 400px;
  aspect-ratio: 1/1;
  object-fit: contain;
  border-radius: 15px;
  filter: drop-shadow(0 0 30px rgba(245, 213, 71, 0.5));
  transition: all 0.3s ease;
}

.news-admin-photo:hover {
  transform: translateY(-5px) scale(1.05);
  filter: drop-shadow(0 0 50px rgba(245, 213, 71, 0.7));
}

/* Magical Sparkles */
.magical-sparkles {
  position: absolute;
  inset: 0;
  pointer-events: none;
}

.sparkle {
  position: absolute;
  width: 6px;
  height: 6px;
  background: radial-gradient(circle, var(--primary-gold), transparent);
  border-radius: 50%;
  animation: sparkleFloat 3s ease-in-out infinite;
}

.sparkle-1 {
  top: 15%;
  left: 5%;
  animation-delay: 0s;
}

.sparkle-2 {
  top: 70%;
  right: 15%;
  animation-delay: 0.5s;
}

.sparkle-3 {
  top: 35%;
  left: 75%;
  animation-delay: 1s;
}

@keyframes sparkleFloat {
  0%, 100% {
    transform: translateY(0) scale(1);
    opacity: 0.3;
  }
  50% {
    transform: translateY(-20px) scale(1.5);
    opacity: 1;
  }
}

/* MAIN WRAPPER */
.hp-admin-wrapper {
  background: 
    linear-gradient(135deg, #0c0c0c 0%, #1c1c1c 50%, #2d2d2d 100%),
    url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="stars" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r="0.5" fill="%23f5d547" opacity="0.3"/><circle cx="18" cy="12" r="0.3" fill="%23ffffff" opacity="0.2"/><circle cx="10" cy="18" r="0.4" fill="%23f5d547" opacity="0.25"/></pattern></defs><rect width="100%" height="100%" fill="url(%23stars)"/></svg>');
  background-size: cover, 100px 100px;
  min-height: 100vh;
  padding: 50px 0;
}

/* ACTION BAR */
.hp-action-bar {
  background: rgba(0, 0, 0, 0.6);
  border-radius: 15px;
  padding: 1rem 1.5rem;
  border: 1px solid rgba(245, 213, 71, 0.3);
  backdrop-filter: blur(10px);
}

.hp-stats .stat-item {
  color: var(--primary-gold);
  font-weight: 500;
  font-family: 'Cinzel', serif;
}

.btn-magical {
  font-family: 'Cinzel', serif;
  font-weight: 600;
  padding: 10px 25px;
  border-radius: 25px;
  text-decoration: none;
  border: 2px solid transparent;
  transition: all 0.3s ease;
  display: inline-block;
}

.btn-create {
  background: linear-gradient(45deg, var(--primary-gold), #ffd700);
  color: var(--deep-black);
  border: 2px solid var(--primary-gold);
}

.btn-create:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(245, 213, 71, 0.4);
  color: var(--deep-black);
}

.btn-logout {
  background: transparent;
  color: var(--primary-gold);
  border: 2px solid var(--primary-gold);
  padding: 8px 20px;
  font-size: 0.9rem;
}

.btn-logout:hover {
  background: var(--primary-gold);
  color: var(--deep-black);
  transform: translateY(-2px);
}

/* ADMIN CARD */
.hp-admin-card {
  background: rgba(0, 0, 0, 0.8);
  border-radius: 20px;
  border: 2px solid rgba(245, 213, 71, 0.3);
  backdrop-filter: blur(15px);
  overflow: hidden;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
}

.hp-admin-card .card-header {
  background: linear-gradient(45deg, rgba(245, 213, 71, 0.2), rgba(106, 76, 147, 0.2));
  border-bottom: 2px solid rgba(245, 213, 71, 0.3);
  padding: 1.5rem;
}

.hp-admin-card .card-header h5 {
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
  font-weight: 600;
}

/* TABLE STYLES */
.hp-admin-table {
  color: #ffffff;
}

.hp-admin-table thead th {
  background: rgba(245, 213, 71, 0.1);
  border-bottom: 2px solid rgba(245, 213, 71, 0.3);
  color: var(--primary-gold);
  font-weight: 600;
  padding: 1rem 0.75rem;
  font-family: 'Cinzel', serif;
}

.hp-admin-table tbody tr {
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  transition: all 0.3s ease;
}

.hp-admin-table tbody tr:hover {
  background: rgba(245, 213, 71, 0.05);
  transform: translateY(-1px);
}

.hp-admin-table td {
  padding: 1rem 0.75rem;
  vertical-align: middle;
}

.hp-news-thumb {
  width: 60px;
  height: 45px;
  object-fit: cover;
  border-radius: 8px;
  border: 2px solid rgba(245, 213, 71, 0.3);
}

.no-image-placeholder {
  width: 60px;
  height: 45px;
  background: rgba(245, 213, 71, 0.1);
  border-radius: 8px;
  border: 2px dashed rgba(245, 213, 71, 0.3);
  display: flex;
  align-items: center;
  justify-content: center;
  color: rgba(245, 213, 71, 0.5);
}

.btn-group .btn {
  margin-right: 2px;
  border-radius: 6px;
}

.btn-group .btn:last-child {
  margin-right: 0;
}

/* ALERTS */
.hp-alert {
  background: rgba(40, 167, 69, 0.2);
  border: 1px solid rgba(40, 167, 69, 0.5);
  border-radius: 10px;
  color: #d4edda;
}

/* PAGINATION */
.hp-pagination-wrapper .pagination {
  gap: 5px;
}

.hp-pagination-wrapper .page-link {
  background: rgba(245, 213, 71, 0.1);
  border: 1px solid rgba(245, 213, 71, 0.3);
  color: var(--primary-gold);
  border-radius: 8px;
}

.hp-pagination-wrapper .page-link:hover {
  background: rgba(245, 213, 71, 0.2);
  color: #ffd700;
}

.hp-pagination-wrapper .page-item.active .page-link {
  background: linear-gradient(45deg, var(--primary-gold), #ffd700);
  color: var(--deep-black);
  border-color: var(--primary-gold);
}

/* RESPONSIVE DESIGN */
@media (max-width: 992px) {
  .hp-menu {
    display: none;
  }
  
  .hero-content {
    padding-right: 0;
    text-align: center;
    margin-bottom: 2rem;
  }
  
  .hero-title {
    font-size: 2rem;
  }
  
  .hero-subtitle {
    font-size: 1rem;
  }
  
  .news-admin-photo {
    max-width: 250px;
  }
}

@media (max-width: 768px) {
  .hp-action-bar {
    flex-direction: column;
    gap: 1rem;
    text-align: center;
  }
  
  .hero-title {
    font-size: 1.8rem;
  }
  
  .news-admin-photo {
    max-width: 200px;
  }
  
  .hp-admin-table {
    font-size: 0.85rem;
  }
  
  .btn-group {
    flex-direction: column;
    gap: 2px;
  }
  
  .btn-group .btn {
    margin-right: 0;
    width: 100%;
  }
}

@media (max-width: 576px) {
  .hp-navbar {
    padding: 10px 0;
  }
  
  .hp-logo img {
    height: 40px;
  }
  
  .hp-admin-hero {
    padding: 100px 0 60px;
  }
  
  .hero-title {
    font-size: 1.5rem;
  }
  
  .hero-subtitle {
    font-size: 0.9rem;
  }
  
  .news-admin-photo {
    max-width: 180px;
  }
  
  .btn-magical {
    padding: 8px 20px;
    font-size: 0.9rem;
  }
  
  .hp-admin-card {
    margin: 0 10px;
  }
}

/* Custom Scrollbar */
::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: var(--deep-black);
}

::-webkit-scrollbar-thumb {
  background: linear-gradient(45deg, var(--primary-gold), var(--dark-gold));
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(45deg, #ffd700, var(--primary-gold));
}
</style>

@endsection