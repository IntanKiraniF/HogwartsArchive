

@extends('layouts.app')

@section('title', '| Tentang Kami')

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
    <div class="d-flex align-items-center gap-2">
      <form action="{{ route('search') }}" method="GET" class="hp-search-form d-flex">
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

<!-- HERO SECTION -->
<div class="hp-hero-header d-flex align-items-center">
    <div class="hp-hero-overlay"></div>
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <div class="hp-hero-content">
                    <div class="hero-icon mb-4">
                        <i class="bi bi-mortarboard-fill display-1 text-warning"></i>
                    </div>
                    <h1 class="hero-title">About Our Magical School</h1>
                    <p class="hero-subtitle">Menyusuri perjalanan sekolah penuh keajaiban, tempat di mana ilmu pengetahuan, seni, dan teknologi dipelajari dengan dedikasi tinggi.</p>
                    <div class="hero-buttons">
                        <a href="{{ route('gallery.index') }}" class="btn btn-magical btn-primary">
                            <i class="bi bi-images me-2"></i>Lihat Gallery
                        </a>
                        <a href="{{ route('news.index') }}" class="btn btn-magical btn-outline">
                            <i class="bi bi-newspaper me-2"></i>Berita Terkini
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="magical-sparkles">
        <div class="sparkle sparkle-1"></div>
        <div class="sparkle sparkle-2"></div>
        <div class="sparkle sparkle-3"></div>
        <div class="sparkle sparkle-4"></div>
        <div class="sparkle sparkle-5"></div>
    </div>
</div>

<!-- MAIN CONTENT WRAPPER -->
<div class="hp-main-wrapper">
    
    <!-- SEJARAH SECTION -->
    <section class="hp-section hp-bg-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="hp-about-image">
                        <img src="{{ asset('images/Sejarah Sekolah.jpeg') }}" class="img-fluid rounded shadow-lg about-img" alt="Sejarah Sekolah">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hp-about-content">
                        <div class="section-icon mb-3">
                            <i class="bi bi-book-half text-warning fs-1"></i>
                        </div>
                        <h2 class="section-title text-start">Sejarah Kami</h2>
                        <p class="text-light mb-4">
                            Sekolah ini bagaikan <strong class="text-warning">Hogwarts</strong> di dunia nyata, tempat di mana ilmu pengetahuan, seni, dan teknologi 
                            dipelajari dengan penuh dedikasi. Kami percaya bahwa setiap siswa memiliki potensi magis yang harus diasah.
                        </p>
                        <p class="text-light mb-4">
                            Dengan lingkungan yang mendukung, fasilitas lengkap, serta guru yang berdedikasi tinggi, 
                            kami berkomitmen untuk mencetak generasi penerus yang unggul, kreatif, dan berintegritas.
                        </p>
                        <div class="achievement-stats">
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="stat-item">
                                        <i class="bi bi-award-fill text-warning fs-3"></i>
                                        <h4 class="text-warning mt-2">50+</h4>
                                        <p class="text-light small">Penghargaan</p>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-item">
                                        <i class="bi bi-people-fill text-warning fs-3"></i>
                                        <h4 class="text-warning mt-2">2000+</h4>
                                        <p class="text-light small">Siswa</p>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-item">
                                        <i class="bi bi-calendar-check-fill text-warning fs-3"></i>
                                        <h4 class="text-warning mt-2">25+</h4>
                                        <p class="text-light small">Tahun</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- VISI MISI SECTION -->
    <section class="hp-section hp-bg-section-dark">
        <div class="container">
            <h2 class="section-title text-center mb-5">
                <i class="bi bi-star-fill text-warning me-3"></i>
                Visi & Misi
                <i class="bi bi-star-fill text-warning ms-3"></i>
            </h2>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="hp-vision-card h-100">
                        <div class="card-icon mb-4">
                            <i class="bi bi-eye-fill text-warning fs-1"></i>
                        </div>
                        <h3 class="text-warning mb-3">Visi</h3>
                        <p class="text-light">
                            Menjadi sekolah unggulan yang melahirkan siswa berkarakter, berprestasi, 
                            dan mampu menghadapi tantangan global dengan penuh keberanian seperti penyihir sejati.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hp-mission-card h-100">
                        <div class="card-icon mb-4">
                            <i class="bi bi-target text-warning fs-1"></i>
                        </div>
                        <h3 class="text-warning mb-3">Misi</h3>
                        <ul class="mission-list text-light">
                            <li>
                                <i class="bi bi-check-circle-fill text-warning me-2"></i>
                                Mengembangkan potensi siswa secara akademik maupun non-akademik
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill text-warning me-2"></i>
                                Menerapkan pembelajaran inovatif dan kreatif
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill text-warning me-2"></i>
                                Menanamkan nilai kejujuran, kedisiplinan, dan tanggung jawab
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill text-warning me-2"></i>
                                Menciptakan suasana belajar yang inspiratif dan menyenangkan
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FASILITAS SECTION -->
    <section class="hp-section hp-bg-section">
        <div class="container">
            <h2 class="section-title text-center mb-5">
                <i class="bi bi-building text-warning me-3"></i>
                Fasilitas Magis
            </h2>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="hp-facility-card text-center">
                        <div class="facility-icon mb-3">
                            <i class="bi bi-journal-bookmark-fill text-warning fs-1"></i>
                        </div>
                        <h5 class="text-warning mb-2">Perpustakaan</h5>
                        <p class="text-light small">Koleksi buku lengkap layaknya perpustakaan Hogwarts</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="hp-facility-card text-center">
                        <div class="facility-icon mb-3">
                            <i class="bi bi-pc-display-horizontal text-warning fs-1"></i>
                        </div>
                        <h5 class="text-warning mb-2">Lab Komputer</h5>
                        <p class="text-light small">Teknologi terdepan untuk pembelajaran digital</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="hp-facility-card text-center">
                        <div class="facility-icon mb-3">
                            <i class="bi bi-activity text-warning fs-1"></i>
                        </div>
                        <h5 class="text-warning mb-2">Lab Sains</h5>
                        <p class="text-light small">Laboratorium lengkap untuk eksperimen ilmiah</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="hp-facility-card text-center">
                        <div class="facility-icon mb-3">
                            <i class="bi bi-music-note-beamed text-warning fs-1"></i>
                        </div>
                        <h5 class="text-warning mb-2">Ruang Seni</h5>
                        <p class="text-light small">Tempat mengasah kreativitas dan bakat seni</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section class="hp-section hp-contact-section">
        <div class="container">
            <h2 class="section-title text-center mb-5">
                <i class="bi bi-envelope-open-heart text-warning me-3"></i>
                Hubungi Kami
            </h2>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="hp-contact-card text-center">
                        <div class="contact-icon mb-3">
                            <i class="bi bi-geo-alt-fill text-warning fs-1"></i>
                        </div>
                        <h5 class="text-warning mb-2">Alamat</h5>
                        <p class="text-light">Jl. Hogwarts No. 123, Kota Magis, Indonesia</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="hp-contact-card text-center">
                        <div class="contact-icon mb-3">
                            <i class="bi bi-telephone-fill text-warning fs-1"></i>
                        </div>
                        <h5 class="text-warning mb-2">Telepon</h5>
                        <p class="text-light">+62 123 456 789</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="hp-contact-card text-center">
                        <div class="contact-icon mb-3">
                            <i class="bi bi-envelope-at-fill text-warning fs-1"></i>
                        </div>
                        <h5 class="text-warning mb-2">Email</h5>
                        <p class="text-light">info@hogwarts-school.edu</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- QUOTE SECTION -->
    <section class="hp-section hp-quote-section">
        <div class="container text-center">
            <h2 class="section-title">Spells of Wisdom</h2>
            <div class="hp-quote-box mx-auto">
                <i class="bi bi-quote quote-icon text-warning mb-3"></i>
                <blockquote>
                    "It is our choices that show what we truly are, far more than our abilities."
                </blockquote>
                <cite class="text-warning mt-3 d-block">— Albus Dumbledore</cite>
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

/* HERO SECTION */
.hp-hero-header {
  min-height: 70vh;
  background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 50%, #16213e 100%);
  position: relative;
  display: flex;
  align-items: center;
  padding: 120px 0 80px;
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

.hero-icon {
  animation: float 3s ease-in-out infinite;
}

@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}

.hero-title {
  font-family: 'Cinzel', serif;
  font-size: clamp(2.5rem, 5vw, 3.5rem);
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
  font-size: clamp(1rem, 2vw, 1.2rem);
  color: rgba(255, 255, 255, 0.9);
  line-height: 1.6;
  margin-bottom: 2.5rem;
  font-weight: 400;
  max-width: 600px;
  margin-left: auto;
  margin-right: auto;
}

/* Hero Buttons */
.hero-buttons {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
  justify-content: center;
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
  display: inline-flex;
  align-items: center;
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

/* Magical Sparkles */
.magical-sparkles {
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 3;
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
  left: 15%;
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
  top: 25%;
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

.section-title.text-start::after {
  left: 0;
  transform: none;
}

/* Background Sections */
.hp-bg-section {
  background: rgba(17, 17, 17, 0.8);
  backdrop-filter: blur(5px);
}

.hp-bg-section-dark {
  background: rgba(45, 45, 45, 0.9);
  backdrop-filter: blur(5px);
  color: var(--primary-gold);
}

/* About Image */
.about-img {
  border: 3px solid rgba(245, 213, 71, 0.3);
  transition: all 0.3s ease;
}

.about-img:hover {
  transform: scale(1.02);
  border-color: var(--primary-gold);
  box-shadow: 0 15px 35px rgba(245, 213, 71, 0.3);
}

/* Stats */
.achievement-stats {
  margin-top: 30px;
}

.stat-item {
  background: rgba(255, 255, 255, 0.05);
  border-radius: 15px;
  padding: 20px;
  transition: all 0.3s ease;
}

.stat-item:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(245, 213, 71, 0.3);
  background: rgba(245, 213, 71, 0.1);
}

/* Vision & Mission Cards */
.hp-vision-card,
.hp-mission-card {
  background: rgba(255, 255, 255, 0.05);
  padding: 30px;
  border-radius: 20px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hp-vision-card:hover,
.hp-mission-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 35px rgba(245, 213, 71, 0.2);
}

.mission-list {
  list-style: none;
  padding: 0;
}

.mission-list li {
  margin-bottom: 10px;
  display: flex;
  align-items: center;
}

/* Facilities */
.hp-facility-card {
  background: rgba(255, 255, 255, 0.05);
  padding: 20px;
  border-radius: 15px;
  transition: all 0.3s ease;
}

.hp-facility-card:hover {
  transform: translateY(-5px);
  background: rgba(245, 213, 71, 0.1);
  box-shadow: 0 10px 20px rgba(245, 213, 71, 0.3);
}

/* Contact Cards */
.hp-contact-card {
  background: rgba(255, 255, 255, 0.05);
  padding: 30px;
  border-radius: 15px;
  transition: all 0.3s ease;
}

.hp-contact-card:hover {
  transform: translateY(-5px);
  background: rgba(245, 213, 71, 0.1);
  box-shadow: 0 10px 20px rgba(245, 213, 71, 0.3);
}

/* Quote Section */
.hp-quote-box {
  max-width: 600px;
  background: rgba(255, 255, 255, 0.05);
  border-radius: 20px;
  padding: 40px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
  font-family: 'Dancing Script', cursive;
  font-size: 1.5rem;
  color: #fff;
  transition: all 0.3s ease;
}

.hp-quote-box:hover {
  transform: scale(1.03);
  box-shadow: 0 12px 35px rgba(245, 213, 71, 0.3);
}

.quote-icon {
  font-size: 2.5rem;
  display: block;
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
