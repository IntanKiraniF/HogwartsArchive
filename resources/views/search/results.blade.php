@extends('layouts.app')

@section('title', '| Hasil Pencarian')

@section('content')

<!-- NAVBAR -->
<nav class="hp-navbar">
  <div class="container d-flex justify-content-between align-items-center">
    <a href="{{ route('home') }}" class="hp-logo">
      <img src="{{ asset('images/harrypotter.png') }}" alt="Logo Hogwarts" class="logo-img">
    </a>
    <ul class="hp-menu d-flex list-unstyled mb-0">
      <li><a href="{{ route('news.index') }}" class="{{ request()->routeIs('news.index') ? 'active' : '' }}">News</a></li>
      <li><a href="{{ route('jurusan.index') }}" class="{{ request()->routeIs('jurusan.*') ? 'active' : '' }}">Jurusan</a></li>
      <li><a href="{{ route('gallery.index') }}" class="{{ request()->routeIs('gallery.index') ? 'active' : '' }}">Gallery</a></li>
      <li><a href="{{ route('about.index') }}" class="{{ request()->routeIs('about.index') ? 'active' : '' }}">Tentang Kami</a></li>
    </ul>
    <div class="d-flex align-items-center gap-2">
      <form action="{{ route('search') }}" method="GET" class="hp-search-form d-flex">
        <input type="text" name="q" placeholder="Search..." class="form-control hp-search-input">
        <button type="submit" class="btn btn-search">
          <i class="bi bi-search"></i>
        </button>
      </form>
    </div>
  </div>
</nav>

<div class="hp-main-wrapper">
  <section class="hp-section hp-bg-section">
    <div class="container py-5">
      <h1 class="mb-4 text-warning page-title">
        Hasil Pencarian
      </h1>

      @php($keyword = $query ?? request('q'))

      <p class="text-light mb-4 search-subtitle">
        Menampilkan hasil untuk kata kunci:
        <span class="badge bg-warning text-dark">{{ $keyword }}</span>
      </p>

      @if(($posts->isEmpty() ?? true) && ($galleries->isEmpty() ?? true) && ($jurusans->isEmpty() ?? true))
        <div class="alert alert-dark border-warning text-light" role="alert">
          Tidak ada hasil yang cocok untuk kata kunci tersebut.
        </div>
      @endif

  @if(isset($posts) && $posts->isNotEmpty())
    <div class="mb-5">
      <h3 class="text-warning mb-3 section-heading">Berita / Post</h3>
      <div class="list-group search-list-group">
        @foreach($posts as $post)
          <a href="{{ route('news.show', $post->id) }}" class="list-group-item list-group-item-action search-item">
            <div class="d-flex w-100 gap-3">
              @if($post->image)
                <div class="flex-shrink-0" style="width: 90px;">
                  <img src="{{ $post->photo_url ?? Storage::url('posts/' . $post->image) }}" alt="{{ $post->title }}" class="img-fluid rounded" style="object-fit: cover; height: 70px; width: 100%;">
                </div>
              @endif
              <div class="flex-grow-1">
                <div class="d-flex w-100 justify-content-between">
                  <h5 class="mb-1">{{ $post->title }}</h5>
                  <small>{{ $post->created_at->format('d M Y') }}</small>
                </div>
                @if($post->category)
                  <small class="d-block text-warning">Kategori: {{ $post->category->name }}</small>
                @endif
                <p class="mb-1 mt-2">{{ Str::limit(strip_tags($post->content), 150) }}</p>
              </div>
            </div>
          </a>
        @endforeach
      </div>
      <div class="mt-3">
        <a href="{{ route('news.index') }}" class="btn btn-back btn-sm">Back to News</a>
      </div>
    </div>
  @endif

  @if(isset($galleries) && $galleries->isNotEmpty())
    <div class="mb-5">
      <h3 class="text-warning mb-3 section-heading">Gallery</h3>
      <div class="row g-3">
        @foreach($galleries as $gallery)
          <div class="col-md-4">
            <div class="card bg-dark border-warning h-100 search-card">
              @if($gallery->image_path)
                <img src="{{ asset($gallery->image_path) }}" class="card-img-top" alt="{{ $gallery->title }}">
              @endif
              <div class="card-body">
                <h5 class="card-title text-warning">{{ $gallery->title ?? 'Gallery Item' }}</h5>
                @if($gallery->category)
                  <small class="d-block text-warning mb-2">Kategori: {{ $gallery->category->name }}</small>
                @endif
                @if($gallery->description)
                  <p class="card-text text-light">{{ Str::limit($gallery->description, 120) }}</p>
                @endif
                <a href="{{ route('gallery.index') }}#gallery-{{ $gallery->id }}" class="btn btn-sm btn-outline-warning mt-2">Lihat di Gallery</a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
      <div class="mt-3">
        <a href="{{ route('gallery.index') }}" class="btn btn-back btn-sm">Back to Gallery</a>
      </div>
    </div>
  @endif

  @if(isset($jurusans) && $jurusans->isNotEmpty())
    <div class="mb-5">
      <h3 class="text-warning mb-3 section-heading">Jurusan</h3>
      <div class="list-group search-list-group">
        @foreach($jurusans as $jurusan)
          <a href="{{ route('jurusan.show', $jurusan->slug) }}" class="list-group-item list-group-item-action search-item">
            <div class="d-flex w-100 gap-3">
              @if($jurusan->image)
                <div class="flex-shrink-0" style="width: 90px;">
                  <img src="{{ asset('uploads/jurusan/' . $jurusan->image) }}" alt="{{ $jurusan->name }}" class="img-fluid rounded" style="object-fit: cover; height: 70px; width: 100%;">
                </div>
              @endif
              <div class="flex-grow-1">
                <div class="d-flex w-100 justify-content-between">
                  <h5 class="mb-1">{{ $jurusan->name }}</h5>
                </div>
                @if($jurusan->category)
                  <small class="d-block text-warning">Kategori: {{ $jurusan->category->name }}</small>
                @endif
                @if($jurusan->description)
                  <p class="mb-1 mt-2">{{ Str::limit($jurusan->description, 150) }}</p>
                @endif
              </div>
            </div>
          </a>
        @endforeach
      </div>
      <div class="mt-3">
        <a href="{{ route('jurusan.index') }}" class="btn btn-back btn-sm">Back to Houses</a>
      </div>
    </div>
  @endif

    </div>
  </section>
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap');

:root {
  --primary-gold: #f5d547;
  --dark-gold: #a38c20;
  --deep-black: #0c0c0c;
  --dark-gray: #1c1c1c;
  --medium-gray: #2d2d2d;
  --light-text: #f5f5f5;
  --magical-purple: #6a4c93;
}

.hp-main-wrapper {
  background:
    linear-gradient(
      135deg,
      rgba(12, 12, 12, 0.85) 0%,
      rgba(28, 28, 28, 0.85) 25%,
      rgba(45, 45, 45, 0.85) 50%,
      rgba(28, 28, 28, 0.85) 75%,
      rgba(12, 12, 12, 0.85) 100%
    ),
    url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><pattern id="stars" x="0" y="0" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1" fill="%23f5d547" opacity="0.3"/><circle cx="80" cy="60" r="0.5" fill="%23ffffff" opacity="0.2"/><circle cx="50" cy="90" r="0.8" fill="%23f5d547" opacity="0.25"/></pattern></defs><rect width="100%" height="100%" fill="url(%23stars)"/></svg>');
  background-size: cover, 100px 100px;
  background-attachment: fixed;
  position: relative;
  z-index: 1;
}

/* NAVBAR - samakan dengan halaman utama */
.hp-navbar {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  background: rgba(0, 0, 0, 0.95);
  backdrop-filter: blur(10px);
  padding: 15px 0;
  z-index: 1000;
  border-bottom: 1px solid rgba(245, 213, 71, 0.2);
}

.hp-navbar:hover {
  background: rgba(0, 0, 0, 0.98);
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

.hp-menu li {
  position: relative;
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

.hp-menu li a:hover {
  color: #fff;
  transform: translateY(-2px);
}

.hp-search-form {
  gap: 10px;
}

.hp-search-input {
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid var(--primary-gold);
  color: var(--light-text);
  border-radius: 25px;
  padding: 8px 15px;
  width: 200px;
}

.hp-search-input::placeholder {
  color: rgba(245, 213, 71, 0.7);
}

.btn-search {
  background: linear-gradient(45deg, var(--primary-gold), var(--dark-gold));
  border: none;
  border-radius: 50%;
  width: 40px;
  height: 40px;
  color: var(--deep-black);
}

.hp-section {
  padding: 80px 0;
  position: relative;
}

.hp-bg-section {
  background: rgba(17, 17, 17, 0.8);
  backdrop-filter: blur(5px);
}

.page-title {
  font-family: 'Cinzel', serif;
  text-shadow:
    0 0 20px rgba(245, 213, 71, 0.5),
    0 0 40px rgba(245, 213, 71, 0.3),
    2px 2px 4px rgba(0, 0, 0, 0.8);
}

.search-subtitle {
  font-size: 1rem;
}

.section-heading {
  font-family: 'Cinzel', serif;
}

.search-list-group .search-item {
  background: linear-gradient(145deg, rgba(30, 30, 30, 0.9), rgba(40, 40, 40, 0.9));
  border: 1px solid rgba(245, 213, 71, 0.4);
  color: var(--light-text);
}

.search-list-group .search-item:hover {
  background: linear-gradient(145deg, rgba(45, 45, 45, 0.95), rgba(60, 60, 60, 0.95));
  border-color: #ffd700;
}

.search-card {
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.6);
}

body {
  background: var(--deep-black);
  color: var(--light-text);
}

@media (max-width: 768px) {
  .hp-section {
    padding: 60px 0;
  }
}
</style>

@endsection
