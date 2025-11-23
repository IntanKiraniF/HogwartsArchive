@extends('layouts.app')
@section('title', '| Jurusan')
@section('content')

<nav class="hp-navbar">
  <div class="container d-flex justify-content-between align-items-center">
    <a href="{{ route('home') }}" class="hp-logo">
      <img src="{{ asset('images/harrypotter.png') }}" alt="Logo Hogwarts" class="logo-img">
    </a>
    <ul class="hp-menu d-flex list-unstyled mb-0">
      <li><a href="{{ route('news.index') }}" class="{{ request()->routeIs('news.index') ? 'active' : '' }}">News</a></li>
      <li><a href="{{ route('jurusan.index') }}" class="active">Houses</a></li>
      <li><a href="{{ route('gallery.index') }}" class="{{ request()->routeIs('gallery.index') ? 'active' : '' }}">Gallery</a></li>
      <li><a href="{{ route('about.index') }}" class="{{ request()->routeIs('about.index') ? 'active' : '' }}">About Us</a></li>
    </ul>
    <div class="d-flex align-items-center gap-2">
      <form action="{{ route('search') }}" method="GET" class="hp-search-form d-flex">
        <input type="hidden" name="scope" value="jurusans">
        <input type="text" name="q" placeholder="Search..." class="form-control hp-search-input">
        <button type="submit" class="btn btn-search">
          <i class="bi bi-search"></i>
        </button>
      </form>
      <a href="{{ route('home') }}" class="btn btn-back">
        <i class="bi bi-arrow-left me-2"></i>Back to Home
      </a>
    </div>
  </div>
</nav>

<div class="hp-hero-header d-flex align-items-center">
  <div class="hp-hero-overlay"></div>
  <div class="container position-relative text-center">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="hp-hero-content">
          <h1 class="hero-title">Our Magical Houses</h1>
          <p class="hero-subtitle">Lihat semua jurusan Hogwarts lengkap dengan deskripsi singkat dan pilih yang paling cocok denganmu.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="hp-main-wrapper">
  <section class="hp-section hp-bg-section">
    <div class="container">
      <h2 class="section-title text-center">Daftar Jurusan</h2>
      <div class="row g-4">
        @if(isset($jurusans) && $jurusans->count() > 0)
          @foreach($jurusans as $house)
          <div class="col-md-6 col-lg-3">
            <div class="hp-house-card h-100 shadow d-flex flex-column text-center">
              @if($house->image)
                <div class="mb-3">
                  <img src="{{ asset('uploads/jurusan/' . $house->image) }}" alt="{{ $house->name }}" class="img-fluid rounded">
                </div>
              @endif
              <h4>{{ $house->name }}</h4>
              <p>{{ Str::limit($house->description, 120) }}</p>
              <div class="mt-auto">
                <a href="{{ route('jurusan.show', $house->slug) }}" class="btn btn-read btn-sm">Deskripsi selengkapnya</a>
              </div>
            </div>
          </div>
          @endforeach
        @else
          <p class="text-center text-light">Belum ada data jurusan.</p>
        @endif
      </div>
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

/* MAIN WRAPPER - Background Hogwarts */
.hp-main-wrapper {
  background:
    linear-gradient(135deg, rgba(12,12,12,0.85) 0%, rgba(28,28,28,0.85) 25%, rgba(45,45,45,0.85) 50%, rgba(28,28,28,0.85) 75%, rgba(12,12,12,0.85) 100%),
    url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><pattern id="stars" x="0" y="0" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1" fill="%23f5d547" opacity="0.3"/><circle cx="80" cy="60" r="0.5" fill="%23ffffff" opacity="0.2"/><circle cx="50" cy="90" r="0.8" fill="%23f5d547" opacity="0.25"/></pattern></defs><rect width="100%" height="100%" fill="url(%23stars)"/></svg>');
  background-size: cover, 100px 100px;
  background-attachment: fixed;
  position: relative;
  z-index: 1;
}

/* SECTIONS */
.hp-section {
  padding: 80px 0;
  position: relative;
}

.section-title {
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
  font-size: 2.5rem;
  margin-bottom: 3rem;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
  position: relative;
}

.section-title::after {
  content: '';
  position: absolute;
  bottom: -10px;
  left: 50%;
  transform: translateX(-50%);
  width: 100px;
  height: 3px;
  background: linear-gradient(45deg, var(--primary-gold), var(--magical-purple));
}

.hp-bg-section {
  background: rgba(17, 17, 17, 0.8);
  backdrop-filter: blur(5px);
}

/* NAVBAR STYLES (sama seperti home) */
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

/* HERO SECTION (sama seperti home) */
.hp-hero-header {
  min-height: 100vh;
  background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 50%, #16213e 100%);
  position: relative;
  display: flex;
  align-items: center;
  padding: 100px 0 50px;
  overflow: hidden;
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

.hp-hero-header::before {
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

.hp-hero-content {
  position: relative;
  z-index: 10;
  padding: 2rem 0;
}

.hero-title {
  font-family: 'Cinzel', serif;
  font-size: clamp(2.5rem, 5vw, 4rem);
  font-weight: 700;
  color: var(--primary-gold);
  margin-bottom: 1.5rem;
  text-shadow:
    0 0 20px rgba(245, 213, 71, 0.5),
    0 0 40px rgba(245, 213, 71, 0.3),
    2px 2px 4px rgba(0, 0, 0, 0.8);
}

.hero-subtitle {
  font-size: clamp(1rem, 2vw, 1.3rem);
  color: rgba(255, 255, 255, 0.9);
  line-height: 1.6;
  margin-bottom: 2.5rem;
  font-weight: 400;
  max-width: 600px;
  margin-left: auto;
  margin-right: auto;
}

/* House cards & footer tetap seperti sebelumnya */
.hp-house-card {
  background: linear-gradient(145deg, rgba(245, 213, 71, 0.15), rgba(245, 213, 71, 0.1));
  border: 2px solid var(--primary-gold);
  padding: 2rem;
  border-radius: 15px;
  color: var(--light-text);
  transition: all 0.3s ease;
  backdrop-filter: blur(10px);
}

.hp-house-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 30px rgba(245, 213, 71, 0.2);
  border-color: #ffd700;
}

.hp-house-card h4 {
  font-family: 'Cinzel', serif;
  color: var(--primary-gold);
}

.btn-read {
  background: linear-gradient(45deg, var(--forest-green), var(--magical-purple));
  color: #fff;
  border: none;
  border-radius: 25px;
  padding: 8px 20px;
  font-weight: 600;
}

.btn-back {
  background: rgba(0, 0, 0, 0.9);
  color: var(--primary-gold);
  border: 1px solid rgba(245, 213, 71, 0.6);
  border-radius: 25px;
  padding: 8px 20px;
  font-weight: 600;
  font-family: 'Cinzel', serif;
}

.btn-back:hover {
  background: rgba(20, 20, 20, 0.98);
  color: #fff;
}

</style>

@endsection
