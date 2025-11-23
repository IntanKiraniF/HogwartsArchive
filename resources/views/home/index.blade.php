@extends('layouts.app')
@section('title', '| Beranda')
@section('content')

<!-- NAVBAR -->
<nav class="hp-navbar">
  <div class="container d-flex justify-content-between align-items-center">
    <a href="{{ route('home') }}" class="hp-logo">
      <img src="{{ asset('images/harrypotter.png') }}" alt="Logo Hogwarts" class="logo-img">
    </a>
    <ul class="hp-menu d-flex list-unstyled mb-0">
      <li><a href="{{ route('news.index') }}" class="{{ request()->routeIs('news.index') ? 'active' : '' }}">News</a></li>
      <li><a href="{{ route('jurusan.index') }}" class="{{ request()->routeIs('jurusan.index') ? 'active' : '' }}">Houses</a></li>
      <li><a href="{{ route('gallery.index') }}" class="{{ request()->routeIs('gallery.index') ? 'active' : '' }}">Gallery</a></li>
      <li><a href="{{ route('about.index') }}" class="{{ request()->routeIs('about.index') ? 'active' : '' }}">About Us</a></li>
    </ul>
    <form action="{{ route('search') }}" method="GET" class="hp-search-form d-flex">
      <input type="text" name="q" placeholder="Search..." class="form-control hp-search-input">
      <button type="submit" class="btn btn-search">
        <i class="bi bi-search"></i>
      </button>
    </form>
  </div>
</nav>

<!-- HERO SECTION -->
<div class="hp-hero-header d-flex align-items-center">
    <div class="hp-hero-overlay"></div>
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hp-hero-content">
                    <h1 class="hero-title">Welcome to Hogwarts</h1>
                    <p class="hero-subtitle">Masuki dunia sihir dan keajaiban, di mana siswa belajar, berkreasi, dan mengukir kenangan magis bersama teman-teman terbaik mereka.</p>
                    <div class="hero-buttons">
                        <a href="{{ route('gallery.index') }}" class="btn btn-magical btn-primary">Jelajahi Gallery</a>
                        <a href="{{ route('about.index') }}" class="btn btn-magical btn-outline">About Us</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hp-hero-images">
                    <div class="character-img character-1">
                        <img src="{{ asset('images/harry potter.jpeg') }}" alt="Harry Potter" class="img-fluid">
                    </div>
                    <div class="character-img character-2">
                        <img src="{{ asset('images/hermione.jpeg') }}" alt="Hermione Granger" class="img-fluid">
                    </div>
                    <div class="character-img character-3">
                        <img src="{{ asset('images/ron weasley.jpeg') }}" alt="Ron Weasley" class="img-fluid">
                    </div>
                    <div class="magical-sparkles">
                        <div class="sparkle sparkle-1"></div>
                        <div class="sparkle sparkle-2"></div>
                        <div class="sparkle sparkle-3"></div>
                        <div class="sparkle sparkle-4"></div>
                        <div class="sparkle sparkle-5"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="hp-hero-train">
        <img src="{{ asset('images/kereta.png') }}" alt="Hogwarts Express" class="train-img">
    </div>
</div>

<!-- MAIN CONTENT WRAPPER -->
<div class="hp-main-wrapper">
    
    <!-- GALERI TERBARU -->
    <section class="hp-section hp-bg-section">
      <div class="container">
        <h2 class="section-title text-center">Latest Memories</h2>
        <div class="hp-gallery-carousel">
          @if(isset($latest_galleries) && $latest_galleries->count() > 0)
            <div id="galleryCarousel" class="carousel slide" data-bs-ride="carousel">
              <div class="carousel-inner">
                @foreach($latest_galleries->chunk(3) as $index => $chunk)
                <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                  <div class="row g-3">
                    @foreach($chunk as $gallery)
                    <div class="col-md-4">
                      <div class="hp-photo-frame">
                        @if($gallery->image_path)
                          <img src="{{ asset($gallery->image_path) }}"
                               alt="{{ $gallery->title }}"
                               class="img-fluid"
                               loading="lazy">
                        @else
                          <div class="d-flex align-items-center justify-content-center bg-dark text-light border border-warning rounded" style="height: 200px;">
                            <span>No Image</span>
                          </div>
                        @endif
                      </div>
                      <small class="text-center d-block mt-2 text-light">{{ $gallery->title ?? 'Untitled' }}</small>
                    </div>
                    @endforeach
                  </div>
                </div>
                @endforeach
              </div>
            </div>
          @else
            <p class="text-center text-light">Belum ada foto</p>
          @endif
        </div>
      </div>
    </section>

    <!-- BERITA -->
    <section class="hp-section hp-bg-section-dark">
      <div class="container">
        <h2 class="section-title text-center">The Daily Prophet</h2>
        <div class="row">
          @if(isset($latest_news) && $latest_news->count() > 0)
            @foreach($latest_news as $news)
            <div class="col-md-4">
              <div class="hp-news-card h-100 shadow-lg">
                <h5>{{ $news->title }}</h5>
                <p>{{ Str::limit($news->content, 100) }}</p>
                <a href="{{ route('news.show', $news->id) }}" class="btn btn-sm btn-read">Read More</a>
              </div>
            </div>
            @endforeach
          @else
            <p class="text-center text-light">Belum ada berita</p>
          @endif
        </div>
      </div>
    </section>

    <!-- JURUSAN / HOUSES -->
    <section class="hp-section hp-houses-section hp-bg-section">
      <div class="container text-center">
        <h2 class="section-title">Our Magical Houses</h2>
        <div class="row g-4">
          @if(isset($jurusan) && $jurusan->count() > 0)
            @foreach($jurusan as $item)
            <div class="col-md-3">
              <div class="hp-house-card h-100 shadow d-flex flex-column">
                @if($item->image)
                  <div class="mb-3">
                    <img src="{{ asset('uploads/jurusan/' . $item->image) }}" alt="{{ $item->name }}" class="img-fluid rounded">
                  </div>
                @endif
                <h4>{{ $item->name }}</h4>
                <p>{{ Str::limit($item->description, 100) }}</p>
                <div class="mt-auto">
                  <a href="{{ route('jurusan.show', $item->slug) }}" class="btn btn-read btn-sm">Deskripsi selengkapnya</a>
                </div>
              </div>
            </div>
            @endforeach
          @else
            <p class="text-light">Belum ada data jurusan.</p>
          @endif
        </div>
      </div>
    </section>

    <!-- TENTANG SECTION - FIXED -->
    @if(isset($about) && $about)
    <section class="hp-section hp-about-section">
        <div class="container text-center">
            <h2 class="section-title text-light">About Our School</h2>
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="hp-about-content">
                        <h3 class="text-light mb-4">{{ $about->title }}</h3>
                        <p class="text-light mb-4">{{ Str::limit($about->description, 300) }}</p>
                        
                        @if($about->contact_info)
                        <div class="contact-info mb-4">
                            @if(is_array($about->contact_info))
                                @if(isset($about->contact_info['phone']))
                                <div class="contact-item mb-2">
                                    <i class="bi bi-telephone-fill text-warning me-2"></i>
                                    <span class="text-light">{{ $about->contact_info['phone'] }}</span>
                                </div>
                                @endif
                                @if(isset($about->contact_info['email']))
                                <div class="contact-item mb-2">
                                    <i class="bi bi-envelope-fill text-warning me-2"></i>
                                    <span class="text-light">{{ $about->contact_info['email'] }}</span>
                                </div>
                                @endif
                            @else
                                <div class="contact-item mb-2">
                                    <i class="bi bi-info-circle-fill text-warning me-2"></i>
                                    <span class="text-light">{{ $about->contact_info }}</span>
                                </div>
                            @endif
                        </div>
                        @endif
                        
                        <a href="{{ route('about.index') }}" class="btn btn-magical btn-primary">
                            Selengkapnya
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="hp-about-image">
                        @if($about->image)
                        <img src="{{ asset('storage/' . $about->image) }}" 
                             class="img-fluid rounded shadow-lg" 
                             alt="{{ $about->title }}">
                        @else
                        <div class="default-image bg-warning rounded d-flex align-items-center justify-content-center text-dark shadow-lg" 
                             style="height: 300px;">
                            <div class="text-center">
                                <i class="bi bi-mortarboard fs-1 mb-3"></i>
                                <h3>{{ $about->title }}</h3>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- TESTIMONI -->
    <section class="hp-section hp-quote-section">
      <div class="container text-center">
        <h2 class="section-title">Spells of Wisdom</h2>
        <div class="hp-quote-box mx-auto">
          <blockquote>
            "Happiness can be found even in the darkest of times, if one only remembers to turn on the light."
          </blockquote>
        </div>
      </div>
    </section>

</div>

<style>
/* Import Font Google yang Bagus untuk Tema Magical */
@import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@400;500;600;700&display=swap');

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

/* MAIN WRAPPER - Background Hogwarts */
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

.hp-main-wrapper::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: 
    radial-gradient(ellipse at top, rgba(106, 76, 147, 0.1) 0%, transparent 70%),
    radial-gradient(ellipse at bottom, rgba(45, 80, 22, 0.1) 0%, transparent 70%),
    linear-gradient(180deg, rgba(245, 213, 71, 0.05) 0%, transparent 20%, transparent 80%, rgba(245, 213, 71, 0.05) 100%);
  z-index: -1;
  animation: magicalBackground 15s ease-in-out infinite alternate;
}

@keyframes magicalBackground {
  0% {
    background: 
      radial-gradient(ellipse at top left, rgba(106, 76, 147, 0.1) 0%, transparent 70%),
      radial-gradient(ellipse at bottom right, rgba(45, 80, 22, 0.1) 0%, transparent 70%);
  }
  100% {
    background: 
      radial-gradient(ellipse at top right, rgba(245, 213, 71, 0.08) 0%, transparent 70%),
      radial-gradient(ellipse at bottom left, rgba(106, 76, 147, 0.08) 0%, transparent 70%);
  }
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
  transition: all 0.3s ease;
}

.btn-search:hover {
  transform: scale(1.1);
  box-shadow: 0 5px 15px rgba(245, 213, 71, 0.4);
}

/* foto geser */
 body {
        background: #0b0b0b;
        color: #fff;
        font-family: 'Poppins', sans-serif;
    }

    /* tambahan kecil untuk carousel */
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        filter: invert(1) drop-shadow(0 0 5px var(--primary-gold));
        transition: transform 0.3s ease;
    }
    .carousel-control-prev:hover .carousel-control-prev-icon,
    .carousel-control-next:hover .carousel-control-next-icon {
        transform: scale(1.3);
    }
    .carousel-indicators [data-bs-target] {
        background-color: var(--primary-gold);
        width: 12px;
        height: 12px;
        border-radius: 50%;
        opacity: 0.6;
        transition: all 0.3s ease;
    }
    .carousel-indicators .active {
        opacity: 1;
        transform: scale(1.3);
        box-shadow: 0 0 10px var(--primary-gold);
    }
/* HERO SECTION */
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

/* Hero Content */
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
  line-height: 1.2;
  animation: titleGlow 3s ease-in-out infinite alternate;
}

@keyframes titleGlow {
  0% { 
    text-shadow: 
      0 0 20px rgba(245, 213, 71, 0.5),
      0 0 40px rgba(245, 213, 71, 0.3),
      2px 2px 4px rgba(0, 0, 0, 0.8);
  }
  100% { 
    text-shadow: 
      0 0 30px rgba(245, 213, 71, 0.8),
      0 0 60px rgba(245, 213, 71, 0.4),
      2px 2px 4px rgba(0, 0, 0, 0.8);
  }
}

.hero-subtitle {
  font-size: clamp(1rem, 2vw, 1.3rem);
  color: rgba(255, 255, 255, 0.9);
  line-height: 1.6;
  margin-bottom: 2.5rem;
  font-weight: 400;
  max-width: 500px;
}

/* Hero Buttons */
.hero-buttons {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
}

.btn-magical {
  font-family: 'Cinzel', serif;
  font-weight: 600;
  padding: 12px 30px;
  border-radius: 30px;
  text-decoration: none;
  position: relative;
  overflow: hidden;
  transition: all 0.4s ease;
  border: 2px solid transparent;
}

.btn-magical.btn-primary {
  background: linear-gradient(45deg, var(--primary-gold), #ffd700);
  color: var(--deep-black);
  box-shadow: 0 8px 25px rgba(245, 213, 71, 0.3);
}

.btn-magical.btn-primary:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 35px rgba(245, 213, 71, 0.5);
  background: linear-gradient(45deg, #ffd700, var(--primary-gold));
  color: var(--deep-black);
}

.btn-magical.btn-outline {
  background: transparent;
  color: var(--primary-gold);
  border: 2px solid var(--primary-gold);
}

.btn-magical.btn-outline:hover {
  background: var(--primary-gold);
  color: var(--deep-black);
  transform: translateY(-3px);
  box-shadow: 0 8px 25px rgba(245, 213, 71, 0.3);
}

/* Hero Images */
.hp-hero-images {
  position: relative;
  height: 650px;
  z-index: 10;
}

.character-img {
  position: absolute;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
  transition: all 0.5s ease;
  border: 3px solid rgba(245, 213, 71, 0.3);
}

.character-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: brightness(1.1) contrast(1.1);
}

.character-1 {
  width: 240px;
  height: 300px;
  top: 80px;
  left: 20px;
  z-index: 3;
  animation: floatHarry 6s ease-in-out infinite;
}

.character-2 {
  width: 220px;
  height: 280px;
  top: 40px;
  left: 200px;
  z-index: 2;
  animation: floatHermione 5s ease-in-out infinite 1s;
}

.character-3 {
  width: 200px;
  height: 260px;
  top: 120px;
  right: 30px;
  z-index: 1;
  animation: floatRon 7s ease-in-out infinite 2s;
}

@keyframes floatHarry {
  0%, 100% { transform: translateY(0) rotate(-1deg); }
  50% { transform: translateY(-15px) rotate(1deg); }
}

@keyframes floatHermione {
  0%, 100% { transform: translateY(0) rotate(1deg); }
  50% { transform: translateY(-20px) rotate(-1deg); }
}

@keyframes floatRon {
  0%, 100% { transform: translateY(0) rotate(0.5deg); }
  50% { transform: translateY(-10px) rotate(-0.5deg); }
}

.character-img:hover {
  transform: scale(1.05) translateY(-10px) !important;
  box-shadow: 0 25px 50px rgba(245, 213, 71, 0.4);
  z-index: 5 !important;
  border-color: var(--primary-gold);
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

.sparkle-4 {
  top: 85%;
  left: 40%;
  animation-delay: 1.5s;
}

.sparkle-5 {
  top: 5%;
  right: 25%;
  animation-delay: 2s;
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

/* Kereta Animation */
.hp-hero-train {
  position: absolute;
  bottom: -50px;
  right: -300px;
  z-index: 1;
  max-width: 30%;
  opacity: 0.3;
  animation: trainMove 15s ease-in-out infinite;
}

.train-img {
  width: 100%;
  filter: brightness(0.7);
}

@keyframes trainMove {
  0% { right: -300px; opacity: 0; }
  20% { right: 50px; opacity: 0.3; }
  80% { right: 50px; opacity: 0.3; }
  100% { right: -300px; opacity: 0; }
}

/* SECTIONS GENERAL */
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

/* Background Sections dengan Overlay Transparency */
.hp-bg-section {
  background: rgba(17, 17, 17, 0.8);
  backdrop-filter: blur(5px);
}

.hp-bg-section-dark {
  background: rgba(45, 45, 45, 0.9);
  backdrop-filter: blur(5px);
  color: var(--primary-gold);
}

/* About Section - Enhanced */
.hp-about-section {
  background: rgba(28, 28, 28, 0.9);
  backdrop-filter: blur(8px);
  position: relative;
}

.hp-about-section::before {
  content: '';
  position: absolute;
  inset: 0;
  background: 
    radial-gradient(circle at 25% 75%, rgba(106, 76, 147, 0.1) 0%, transparent 50%),
    radial-gradient(circle at 75% 25%, rgba(245, 213, 71, 0.08) 0%, transparent 50%);
  z-index: -1;
}

.hp-about-content {
  text-align: left;
}

.contact-info {
  background: rgba(245, 213, 71, 0.1);
  border-radius: 15px;
  padding: 1.5rem;
  border: 1px solid rgba(245, 213, 71, 0.3);
}

.contact-item {
  display: flex;
  align-items: center;
}

/* Gallery Styles */
.hp-photo-frame {
  position: relative;
  overflow: hidden;
  border-radius: 15px;
  transition: all 0.3s ease;
  border: 2px solid rgba(245, 213, 71, 0.3);
}

.hp-photo-frame img {
  height: 250px;
  width: 100%;
  object-fit: cover;
  transition: transform 0.3s ease;
}

.hp-photo-frame:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 35px rgba(245, 213, 71, 0.3);
  border-color: var(--primary-gold);
}

.hp-photo-frame:hover img {
  transform: scale(1.05);
}

/* News Card */
.hp-news-card {
  background: linear-gradient(145deg, rgba(30, 30, 30, 0.9), rgba(50, 50, 50, 0.9));
  border: 2px solid var(--primary-gold);
  border-radius: 15px;
  padding: 2rem;
  color: var(--primary-gold);
  transition: all 0.3s ease;
  backdrop-filter: blur(10px);
}

.hp-news-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 20px 40px rgba(245, 213, 71, 0.2);
  border-color: #ffd700;
  background: linear-gradient(145deg, rgba(40, 40, 40, 0.9), rgba(60, 60, 60, 0.9));
}

.hp-news-card h5 {
  font-family: 'Cinzel', serif;
  margin-bottom: 1rem;
  color: #ffd700;
}

.btn-read {
  background: linear-gradient(45deg, var(--forest-green), var(--magical-purple));
  color: #fff;
  border: none;
  border-radius: 25px;
  padding: 8px 20px;
  transition: all 0.3s ease;
  font-weight: 600;
}

.btn-read:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(106, 76, 147, 0.4);
  background: linear-gradient(45deg, var(--magical-purple), var(--forest-green));
  color: #fff;
}

/* Houses Cards */
.hp-house-card {
  background: linear-gradient(145deg, rgba(245, 213, 71, 0.15), rgba(245, 213, 71, 0.1));
  border: 2px solid var(--primary-gold);
  padding: 2rem;
  border-radius: 15px;
  color: var(--light-text);
  transition: all 0.3s ease;
  text-align: center;
  backdrop-filter: blur(10px);
}

.hp-house-card:hover {
  background: linear-gradient(145deg, rgba(245, 213, 71, 0.25), rgba(245, 213, 71, 0.15));
  transform: translateY(-5px);
  box-shadow: 0 15px 30px rgba(245, 213, 71, 0.2);
  border-color: #ffd700;
}

.hp-house-card h4 {
  font-family: 'Cinzel', serif;
  color: var(--primary-gold);
  margin-bottom: 1rem;
  font-size: 1.5rem;
}

/* Quote Section */
.hp-quote-section {
  background: rgba(15, 15, 15, 0.9);
  backdrop-filter: blur(8px);
}

.hp-quote-box {
  background: rgba(0, 0, 0, 0.8);
  border: 2px solid var(--primary-gold);
  border-radius: 20px;
  padding: 3rem;
  max-width: 700px;
  backdrop-filter: blur(10px);
}

.hp-quote-box blockquote {
  color: var(--primary-gold);
  font-style: italic;
  font-size: 1.4rem;
  font-family: 'Dancing Script', cursive;
  line-height: 1.6;
  margin: 0;
  text-align: center;
}

/* RESPONSIVE ENHANCEMENTS untuk Background Image */
@media (max-width: 992px) {
  .hp-main-wrapper {
    background-attachment: scroll; /* Untuk mobile performance */
    background-position: center top;
  }
  
  .hp-bg-section, 
  .hp-bg-section-dark, 
  .hp-about-section, 
  .hp-quote-section {
    margin: 10px;
    border-radius: 15px;
  }
}

@media (max-width: 768px) {
  .hp-main-wrapper {
    background-position: center center;
  }
  
  .hp-bg-section, 
  .hp-bg-section-dark, 
  .hp-about-section, 
  .hp-quote-section {
    margin: 5px;
    border-radius: 10px;
    backdrop-filter: blur(8px); /* Lebih blur untuk mobile readability */
  }
  
  .hp-bg-section {
    background: rgba(17, 17, 17, 0.85);
  }
  
  .hp-bg-section-dark {
    background: rgba(45, 45, 45, 0.9);
  }
  
  .hp-about-section {
    background: rgba(28, 28, 28, 0.9);
  }
  
  .hp-quote-section {
    background: rgba(15, 15, 15, 0.9);
  }
}

/* Fallback jika image tidak load */
.hp-main-wrapper {
  background-color: var(--deep-black); /* Fallback color */
}

/* Loading state untuk background image */
.hp-main-wrapper::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: 
    linear-gradient(45deg, transparent 40%, rgba(245, 213, 71, 0.1) 50%, transparent 60%),
    linear-gradient(-45deg, transparent 40%, rgba(106, 76, 147, 0.08) 50%, transparent 60%);
  background-size: 200% 200%;
  animation: shimmer 3s ease-in-out infinite;
  opacity: 0.3;
  z-index: -2;
}

@keyframes shimmer {
  0% {
    background-position: -200% -200%;
  }
  50% {
    background-position: 200% 200%;
  }
  100% {
    background-position: -200% -200%;
  }
}

/* Enhanced text readability dengan background Hogwarts */
.section-title {
  text-shadow: 
    0 0 10px rgba(0, 0, 0, 0.8),
    0 0 20px rgba(245, 213, 71, 0.3),
    2px 2px 4px rgba(0, 0, 0, 0.9);
}

.hp-news-card h5,
.hp-house-card h4 {
  text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7);
}

.text-light {
  text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
}
@media (max-width: 1200px) {
  .character-1 {
    width: 200px;
    height: 250px;
    left: 10px;
  }
  
  .character-2 {
    width: 180px;
    height: 230px;
    left: 160px;
  }
  
  .character-3 {
    width: 170px;
    height: 220px;
    right: 20px;
  }
}

@media (max-width: 992px) {
  .hp-menu {
    display: none;
  }
  
  .hp-hero-header {
    text-align: center;
  }
  
  .hp-hero-images {
    height: 400px;
    margin-top: 2rem;
  }
  
  .character-1 {
    width: 160px;
    height: 200px;
    top: 50px;
    left: 20px;
  }
  
  .character-2 {
    width: 150px;
    height: 190px;
    top: 30px;
    left: 150px;
  }
  
  .character-3 {
    width: 140px;
    height: 180px;
    top: 80px;
    right: 10px;
  }
  
  .hero-buttons {
    justify-content: center;
  }
}

@media (max-width: 768px) {
  .hero-title {
    font-size: 2rem;
  }
  
  .hero-subtitle {
    font-size: 1rem;
  }
  
  .hp-search-form {
    display: none;
  }
  
  .hp-hero-images {
    height: 300px;
  }
  
  .character-1 {
    width: 120px;
    height: 150px;
    top: 30px;
    left: 10px;
  }
  
  .character-2 {
    width: 110px;
    height: 140px;
    top: 20px;
    left: 100px;
  }
  
  .character-3 {
    width: 100px;
    height: 130px;
    top: 50px;
    right: 10px;
  }
  
  .hp-about-content {
    text-align: center;
  }
}

@media (max-width: 576px) {
  .hp-navbar {
    padding: 10px 0;
  }
  
  .hp-logo img {
    height: 40px;
  }
  
  .hero-title {
    font-size: 1.8rem;
  }
  
  .hero-subtitle {
    font-size: 0.9rem;
  }
  
  .btn-magical {
    padding: 10px 20px;
    font-size: 0.9rem;
    width: 100%;
    margin-bottom: 0.5rem;
  }
  
  .section-title {
    font-size: 2rem;
  }
  
  .hp-hero-images {
    height: 250px;
  }
  
  .character-1 {
    width: 90px;
    height: 120px;
    top: 20px;
    left: 5px;
  }
  
  .character-2 {
    width: 85px;
    height: 110px;
    top: 10px;
    left: 70px;
  }
  
  .character-3 {
    width: 80px;
    height: 100px;
    top: 30px;
    right: 5px;
  }
  
  .hp-news-card, .hp-house-card {
    padding: 1.5rem;
  }
  
  .hp-quote-box {
    padding: 2rem;
  }
  
  .hp-quote-box blockquote {
    font-size: 1.2rem;
  }
}

/* ADDITIONAL MAGICAL EFFECTS */
.hp-hero-header::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-image: 
    radial-gradient(circle at 25% 25%, rgba(245, 213, 71, 0.1) 0%, transparent 50%),
    radial-gradient(circle at 75% 75%, rgba(106, 76, 147, 0.1) 0%, transparent 50%);
  z-index: 1;
  animation: magicalAura 8s ease-in-out infinite alternate;
}

@keyframes magicalAura {
  0% {
    opacity: 0.3;
    transform: scale(1);
  }
  100% {
    opacity: 0.7;
    transform: scale(1.05);
  }
}

/* Navigation Hover Effects */
.hp-menu li a::before {
  content: '✦';
  position: absolute;
  left: -20px;
  top: 50%;
  transform: translateY(-50%);
  opacity: 0;
  transition: all 0.3s ease;
  color: var(--primary-gold);
}

.hp-menu li a:hover::before {
  opacity: 1;
  left: -15px;
  animation: sparkle 0.6s ease;
}

@keyframes sparkle {
  0%, 100% { transform: translateY(-50%) scale(1); }
  50% { transform: translateY(-50%) scale(1.2); }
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

/* Loading Animation untuk Images */
.character-img img {
  opacity: 0;
  animation: fadeInUp 1s ease forwards;
}

.character-1 img { animation-delay: 0.2s; }
.character-2 img { animation-delay: 0.4s; }
.character-3 img { animation-delay: 0.6s; }

@keyframes fadeInUp {
  0% {
    opacity: 0;
    transform: translateY(30px);
  }
  100% {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Selection Color */
::selection {
  background: var(--primary-gold);
  color: var(--deep-black);
}

::-moz-selection {
  background: var(--primary-gold);
  color: var(--deep-black);
}

/* Focus States untuk Accessibility */
.btn-magical:focus,
.hp-search-input:focus {
  outline: 2px solid var(--primary-gold);
  outline-offset: 2px;
}

.hp-menu li a:focus {
  outline: 1px solid var(--primary-gold);
  outline-offset: 4px;
}

/* Print Styles */
@media print {
  .hp-navbar,
  .hp-hero-train,
  .magical-sparkles {
    display: none !important;
  }
  
  .hp-hero-header {
    height: auto;
    background: white;
    color: black;
  }
  
  .hero-title,
  .section-title {
    color: black !important;
  }
}

/* High Contrast Mode Support */
@media (prefers-contrast: high) {
  .hp-hero-overlay {
    background: rgba(0, 0, 0, 0.8);
  }
  
  .hero-subtitle {
    color: white;
  }
  
  .character-img {
    border: 2px solid white;
  }
}

/* Reduced Motion Support */
@media (prefers-reduced-motion: reduce) {
  *,
  *::before,
  *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
  }
}

/* Dark Mode Enhancement */
@media (prefers-color-scheme: dark) {
  body {
    background: var(--deep-black);
  }
  
  .hp-main-wrapper {
    background-color: var(--deep-black);
  }
}
</style>

@endsection