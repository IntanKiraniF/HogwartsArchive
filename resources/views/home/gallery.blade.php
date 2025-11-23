@extends('layouts.app')
@section('title', '| Magical Gallery')
@section('content')

<!-- CSRF Token for AJAX -->
<meta name="csrf-token" content="{{ csrf_token() }}">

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
        <input type="hidden" name="scope" value="galleries">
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
                        <i class="bi bi-images display-1 text-warning"></i>
                    </div>
                    <h1 class="hero-title">The Hogwarts Memory Vault</h1>
                    <p class="hero-subtitle">Menyusuri perjalanan penuh kenangan ajaib, tempat di mana setiap momen menjadi legenda yang tak terlupakan.</p>
                    <div class="hero-buttons">
                        <a href="{{ route('news.index') }}" class="btn btn-magical btn-primary">
                            <i class="bi bi-newspaper me-2"></i>Berita Terkini
                        </a>
                        <a href="{{ route('about.index') }}" class="btn btn-magical btn-outline">
                            <i class="bi bi-mortarboard-fill me-2"></i>About Us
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

  <!-- GALLERY STATS -->
  <section class="hp-section hp-bg-section">
    <div class="container">
      <div class="section-icon mb-3 text-center">
        <i class="bi bi-bar-chart-fill text-warning fs-1"></i>
      </div>
      <h2 class="section-title text-center">Gallery Statistics</h2>
      <div class="row text-center g-4">
        <div class="col-6 col-md-3">
          <div class="stat-item">
            <i class="bi bi-camera-fill text-warning fs-3"></i>
            <h4 class="text-warning mt-2">{{ $stats['total_galleries'] ?? 0 }}</h4>
            <p class="text-light small">Memories</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="stat-item">
            <i class="bi bi-heart-fill text-warning fs-3"></i>
            <h4 class="text-warning mt-2" id="total-likes">0</h4>
            <p class="text-light small">Total Likes</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="stat-item">
            <i class="bi bi-chat-dots-fill text-warning fs-3"></i>
            <h4 class="text-warning mt-2" id="total-comments">0</h4>
            <p class="text-light small">Comments</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="stat-item">
            <i class="bi bi-share-fill text-warning fs-3"></i>
            <h4 class="text-warning mt-2" id="total-shares">0</h4>
            <p class="text-light small">Shares</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- GALLERY GRID -->
  <section class="hp-section hp-bg-section-dark">
    <div class="container">
      <h2 class="section-title text-center mb-5">
        <i class="bi bi-star-fill text-warning me-3"></i>
        The Chronicles of Hogwarts
        <i class="bi bi-star-fill text-warning ms-3"></i>
      </h2>

      <!-- Gallery Grid -->
      <div class="hp-gallery-grid" id="gallery-grid">
        @if(isset($galleries) && $galleries->count() > 0)
          @foreach($galleries as $index => $gallery)
            <div class="gallery-item" data-gallery-id="{{ $gallery->id }}">
              <div class="hp-photo-frame">
                <div class="photo-container">
                  <!-- Category Badge -->
                  @if($gallery->category)
                    <span class="category-badge">
                      {{ $gallery->category->name }}
                    </span>
                  @endif

                  @if($gallery->image_path)
                    <img src="{{ asset($gallery->image_path) }}" 
                         alt="{{ $gallery->title }}" 
                         class="gallery-image"
                         loading="lazy"
                         onclick="openGalleryModal({{ $gallery->id }})">
                  @else
                    <div class="d-flex align-items-center justify-content-center bg-dark text-light border border-warning rounded" style="height: 280px;">
                      <span>No Image</span>
                    </div>
                  @endif

                  <!-- Social Actions Overlay -->
                  <div class="photo-actions">
                    <!-- Like Button -->
                    <button class="action-btn like-btn" onclick="toggleLike({{ $gallery->id }}, event)">
                      <i class="bi bi-heart"></i>
                      <span class="like-count">{{ $gallery->likes_count ?? 0 }}</span>
                    </button>
                    
                    <!-- Comment Button -->
                    <button class="action-btn comment-btn" onclick="openGalleryModal({{ $gallery->id }})">
                      <i class="bi bi-chat-dots"></i>
                      <span class="comment-count">{{ $gallery->comments_count ?? 0 }}</span>
                    </button>
                    
                    <!-- Share Button -->
                    <button class="action-btn share-btn" onclick="openShareMenu({{ $gallery->id }}, event)">
                      <i class="bi bi-share"></i>
                      <span class="share-count">{{ $gallery->shares_count ?? 0 }}</span>
                    </button>
                  </div>

                  <div class="photo-overlay">
                    <h5 class="photo-title">{{ $gallery->title ?? 'Magical Moment' }}</h5>
                    <p class="photo-meta mb-1">
                      <i class="bi bi-calendar"></i>
                      {{ $gallery->created_at->format('M d, Y') }}
                    </p>
                    @if($gallery->category)
                      <p class="photo-meta small">
                        <i class="bi bi-tag"></i>
                        {{ $gallery->category->name }}
                      </p>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        @else
          <div class="col-12">
            <div class="empty-gallery">
              <i class="bi bi-emoji-frown display-1"></i>
              <h4>No magical memories yet...</h4>
            </div>
          </div>
        @endif
      </div>

      <!-- Pagination -->
      @if(isset($galleries) && $galleries->hasPages())
        <div class="text-center mt-5">
          <div class="hp-pagination">
            {{ $galleries->links() }}
          </div>
        </div>
      @endif
    </div>
  </section>

</div>

<!-- GALLERY MODAL -->
<div class="modal fade" id="galleryModal" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content hp-modal">
      <div class="modal-header">
        <h5 class="modal-title" id="galleryModalTitle">Gallery Detail</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <!-- Image Column -->
          <div class="col-lg-8">
            <img id="modalImage" src="" alt="" class="img-fluid rounded">
            
            <!-- Social Actions -->
            <div class="modal-actions mt-3">
              <button class="action-btn like-btn" id="modalLikeBtn">
                <i class="bi bi-heart"></i>
                <span id="modalLikeCount">0</span> Likes
              </button>
              <button class="action-btn share-btn" id="modalShareBtn" onclick="openShareMenu(currentShareGalleryId, event)">
                <i class="bi bi-share"></i>
                Share
              </button>
            </div>
          </div>
          
          <!-- Comments Column -->
          <div class="col-lg-4">
            <div class="comments-section">
              <h6 class="comments-title">
                <i class="bi bi-chat-dots-fill"></i>
                Comments (<span id="modalCommentCount">0</span>)
              </h6>
              
              <!-- Comment Form -->
              <form id="commentForm" class="comment-form">
                <input type="hidden" id="commentGalleryId">
                <div class="mb-2">
                  <input type="text" class="form-control" id="commentName" placeholder="Your Name" required>
                </div>
                <div class="mb-2">
                  <textarea class="form-control" id="commentText" rows="3" placeholder="Write a comment..." required></textarea>
                </div>
                <button type="submit" class="btn btn-magical btn-sm w-100">
                  <i class="bi bi-send"></i> Post Comment
                </button>
              </form>

              <!-- Comments List -->
              <div class="comments-list mt-4" id="commentsList">
                <div class="text-center text-muted py-3">
                  <i class="bi bi-chat"></i> No comments yet
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- SHARE MENU POPUP -->
<div class="share-popup" id="sharePopup">
  <div class="share-popup-content">
    <h6>Share this memory</h6>
    <div class="share-buttons">
      <button class="share-btn-social facebook" onclick="shareToFacebook()">
        <i class="bi bi-facebook"></i>
      </button>
      <button class="share-btn-social twitter" onclick="shareToTwitter()">
        <i class="bi bi-twitter"></i>
      </button>
      <button class="share-btn-social whatsapp" onclick="shareToWhatsApp()">
        <i class="bi bi-whatsapp"></i>
      </button>
      <button class="share-btn-social copy" onclick="copyLink()">
        <i class="bi bi-link-45deg"></i>
      </button>
    </div>
  </div>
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
  gap: 5px;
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

/* Back to Home button */
.btn-back {
  font-family: 'Cinzel', serif;
  font-weight: 600;
  padding: 10px 22px;
  border-radius: 30px;
  border: 2px solid var(--primary-gold);
  background: linear-gradient(45deg, var(--primary-gold), #ffd700);
  color: var(--deep-black);
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  box-shadow: 0 6px 18px rgba(245, 213, 71, 0.35);
  transition: all 0.3s ease;
}

.btn-back:hover {
  background: linear-gradient(45deg, #ffd700, var(--primary-gold));
  color: var(--deep-black);
  transform: translateY(-2px);
  box-shadow: 0 10px 28px rgba(245, 213, 71, 0.45);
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

.section-icon {
  animation: float 3s ease-in-out infinite;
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

/* Stats */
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

/* GALLERY GRID */
.hp-gallery-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 2rem;
}

.gallery-item {
  position: relative;
  animation: fadeIn 0.6s ease forwards;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

.hp-photo-frame {
  position: relative;
  border-radius: 15px;
  overflow: hidden;
  background: rgba(17, 17, 17, 0.9);
  border: 2px solid rgba(245, 213, 71, 0.3);
  transition: all 0.4s ease;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
}

.hp-photo-frame:hover {
  transform: translateY(-10px);
  box-shadow: 0 20px 40px rgba(245, 213, 71, 0.4);
  border-color: var(--primary-gold);
}

.photo-container {
  position: relative;
  overflow: hidden;
}

.gallery-image {
  width: 100%;
  height: 280px;
  object-fit: cover;
  transition: transform 0.4s ease;
  cursor: pointer;
}

.hp-photo-frame:hover .gallery-image {
  transform: scale(1.1);
}

/* SOCIAL ACTIONS */
.photo-actions {
  position: absolute;
  top: 10px;
  right: 10px;
  display: flex;
  flex-direction: column;
  gap: 8px;
  z-index: 10;
}

.action-btn {
  background: rgba(12, 12, 12, 0.9);
  border: 2px solid var(--primary-gold);
  border-radius: 25px;
  padding: 8px 12px;
  color: var(--primary-gold);
  font-size: 0.9rem;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  gap: 5px;
  backdrop-filter: blur(10px);
}

.action-btn:hover {
  background: var(--primary-gold);
  color: var(--deep-black);
  transform: scale(1.1);
}

.action-btn.liked {
  background: var(--primary-gold);
  color: var(--deep-black);
}

.action-btn i {
  font-size: 1rem;
}

.like-count, .comment-count, .share-count {
  font-weight: 600;
  font-size: 0.85rem;
}

.photo-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  background: linear-gradient(to top, rgba(12, 12, 12, 0.95), transparent);
  padding: 1.5rem;
  transform: translateY(100%);
  transition: transform 0.4s ease;
}

.hp-photo-frame:hover .photo-overlay {
  transform: translateY(0);
}

.photo-title {
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
  font-weight: 600;
  font-size: 1.1rem;
  margin-bottom: 0.5rem;
}

.photo-meta {
  color: #e0e0e0;
  font-size: 0.85rem;
  margin: 0;
}

/* MODAL */
.hp-modal {
  background: linear-gradient(135deg, var(--deep-black), var(--dark-gray));
  border: 2px solid var(--primary-gold);
  border-radius: 15px;
  color: var(--light-text);
}

.hp-modal .modal-header {
  border-bottom: 1px solid rgba(245, 213, 71, 0.3);
}

.hp-modal .modal-title {
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
}

.modal-actions {
  display: flex;
  gap: 1rem;
  padding: 1rem 0;
  border-top: 1px solid rgba(245, 213, 71, 0.3);
}

.modal-actions .action-btn {
  flex: 1;
  justify-content: center;
  padding: 10px 20px;
  font-size: 1rem;
}

/* COMMENTS SECTION */
.comments-section {
  max-height: 500px;
  overflow-y: auto;
}

.comments-title {
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
  margin-bottom: 1rem;
  padding-bottom: 0.5rem;
  border-bottom: 2px solid rgba(245, 213, 71, 0.3);
}

.comment-form .form-control {
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(245, 213, 71, 0.3);
  color: var(--light-text);
  border-radius: 8px;
}

.comment-form .form-control:focus {
  border-color: var(--primary-gold);
  box-shadow: 0 0 0 0.2rem rgba(245, 213, 71, 0.25);
  background: rgba(255, 255, 255, 0.15);
}

.comment-form .form-control::placeholder {
  color: rgba(241, 245, 249, 0.5);
}

.btn-magical.btn-sm {
  font-family: 'Cinzel', serif;
  font-weight: 600;
  padding: 8px 20px;
  border-radius: 25px;
  background: linear-gradient(45deg, var(--primary-gold), var(--dark-gold));
  border: none;
  color: var(--deep-black);
  transition: all 0.3s ease;
}

.btn-magical:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(245, 213, 71, 0.4);
  color: var(--deep-black);
}

.comments-list {
  max-height: 300px;
  overflow-y: auto;
}

.comment-item {
  background: rgba(255, 255, 255, 0.05);
  border-left: 3px solid var(--primary-gold);
  padding: 1rem;
  margin-bottom: 1rem;
  border-radius: 8px;
  transition: all 0.3s ease;
}

.comment-item:hover {
  background: rgba(255, 255, 255, 0.08);
  transform: translateX(5px);
}

.comment-header {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 0.5rem;
}

.comment-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  border: 2px solid var(--primary-gold);
}

.comment-author {
  color: var(--primary-gold);
  font-weight: 600;
  font-size: 0.95rem;
}

.comment-time {
  color: rgba(241, 245, 249, 0.6);
  font-size: 0.8rem;
}

.comment-text {
  color: var(--light-text);
  font-size: 0.9rem;
  line-height: 1.5;
}

/* SHARE POPUP */
.share-popup {
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%) scale(0);
  background: linear-gradient(135deg, var(--deep-black), var(--dark-gray));
  border: 2px solid var(--primary-gold);
  border-radius: 15px;
  padding: 2rem;
  z-index: 10000;
  opacity: 0;
  transition: all 0.3s ease;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
}

.share-popup.active {
  transform: translate(-50%, -50%) scale(1);
  opacity: 1;
}

.share-popup h6 {
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
  text-align: center;
  margin-bottom: 1.5rem;
}

.share-buttons {
  display: flex;
  gap: 1rem;
  justify-content: center;
}

.share-btn-social {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  border: 2px solid var(--primary-gold);
  background: rgba(255, 255, 255, 0.1);
  color: var(--primary-gold);
  font-size: 1.5rem;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
}

.share-btn-social:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(245, 213, 71, 0.4);
}

.share-btn-social.facebook:hover {
  background: #1877f2;
  border-color: #1877f2;
  color: white;
}

.share-btn-social.twitter:hover {
  background: #1da1f2;
  border-color: #1da1f2;
  color: white;
}

.share-btn-social.whatsapp:hover {
  background: #25d366;
  border-color: #25d366;
  color: white;
}

.share-btn-social.copy:hover {
  background: var(--primary-gold);
  border-color: var(--primary-gold);
  color: var(--deep-black);
}

/* EMPTY GALLERY */
.empty-gallery {
  text-align: center;
  padding: 4rem 0;
  color: rgba(245, 213, 71, 0.6);
}

.empty-gallery i {
  color: rgba(245, 213, 71, 0.4);
  margin-bottom: 1rem;
}

/* RESPONSIVE */
@media (max-width: 992px) {
  .hp-menu { display: none; }
  .hp-gallery-grid { grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); }
}

@media (max-width: 768px) {
  .hp-search-form { display: none; }
  .hp-gallery-grid { 
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); 
    gap: 1.5rem; 
  }
  .hero-title { font-size: 2rem; }
  .stat-item { padding: 1rem; }
  .stat-item h4 { font-size: 1.5rem; }
}

@media (max-width: 576px) {
  .hp-gallery-grid { grid-template-columns: 1fr; }
  .gallery-image { height: 250px; }
  .hero-icon i { font-size: 3rem; }
  .section-title { font-size: 1.8rem; }
  .photo-actions { 
    flex-direction: row; 
    top: auto; 
    bottom: 10px; 
    right: 10px; 
  }
  .hero-buttons {
    flex-direction: column;
    align-items: center;
  }
  .btn-magical {
    width: 100%;
    max-width: 300px;
  }
}

/* SCROLLBAR */
::-webkit-scrollbar { width: 8px; }
::-webkit-scrollbar-track { background: var(--deep-black); }
::-webkit-scrollbar-thumb { 
  background: var(--primary-gold); 
  border-radius: 4px; 
}
::-webkit-scrollbar-thumb:hover { 
  background: var(--dark-gold); 
}
</style>

<script>
// CSRF Token Setup
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

// Toggle Like (gunakan route public /gallery/{id}/like)
async function toggleLike(galleryId, event) {
  if (event) {
    event.stopPropagation();
  }

  try {
    const response = await fetch(`/gallery/${galleryId}/like`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json',
      },
    });

    const data = await response.json();

    if (data.success) {
      // Cari tombol yang ditekan (kalau ada)
      let btn = event && event.currentTarget ? event.currentTarget : null;

      // Cari like button & counter di grid untuk gallery ini
      const gridLikeBtn = document.querySelector(`.gallery-item[data-gallery-id="${galleryId}"] .like-btn`);
      const gridLikeCountEl = gridLikeBtn ? gridLikeBtn.querySelector('.like-count') : null;

      // Counter di modal (angka di samping tulisan Likes)
      const modalLikeCountEl = document.getElementById('modalLikeCount');

      // Controller mengembalikan like_count / likeCount
      const newCount = data.like_count ?? data.likeCount ?? 0;

      if (gridLikeCountEl) {
        gridLikeCountEl.textContent = newCount;
      }
      if (modalLikeCountEl) {
        modalLikeCountEl.textContent = newCount;
      }

      // Tentukan tombol mana yang harus diubah state-nya
      if (!btn && gridLikeBtn) {
        btn = gridLikeBtn;
      }

      if (btn) {
        const icon = btn.querySelector('i');

        if (data.liked || data.isLiked) {
          btn.classList.add('liked');
          if (icon) {
            icon.classList.remove('bi-heart');
            icon.classList.add('bi-heart-fill');
          }
        } else {
          btn.classList.remove('liked');
          if (icon) {
            icon.classList.remove('bi-heart-fill');
            icon.classList.add('bi-heart');
          }
        }
      }

      updateTotalLikes();
    }
  } catch (error) {
    console.error('Error:', error);
  }
}

// Open Gallery Modal
function openGalleryModal(galleryId) {
  const modal = new bootstrap.Modal(document.getElementById('galleryModal'));
  loadGalleryData(galleryId);
  modal.show();
}

// Load Gallery Data
async function loadGalleryData(galleryId) {
  document.getElementById('commentGalleryId').value = galleryId;
  currentShareGalleryId = galleryId;
  loadComments(galleryId);
  updateModalLikeButton(galleryId);
}

// Load Comments
async function loadComments(galleryId) {
  try {
    const response = await fetch(`/gallery/${galleryId}/comments`);

    const data = await response.json();
    
    const commentsList = document.getElementById('commentsList');
    document.getElementById('modalCommentCount').textContent = data.count;
    
    if (data.comments.length === 0) {
      commentsList.innerHTML = '<div class="text-center text-muted py-3"><i class="bi bi-chat"></i> No comments yet</div>';
      return;
    }
    
    commentsList.innerHTML = data.comments.map(comment => `
      <div class="comment-item">
        <div class="comment-header">
          <img src="${comment.avatar}" alt="${comment.name}" class="comment-avatar">
          <div>
            <div class="comment-author">${comment.name}</div>
            <div class="comment-time">${comment.time_ago}</div>
          </div>
        </div>
        <div class="comment-text">${comment.comment}</div>
      </div>
    `).join('');
    
    updateTotalComments();
  } catch (error) {
    console.error('Error loading comments:', error);
  }
}

// Submit Comment
document.getElementById('commentForm').addEventListener('submit', async function(e) {
  e.preventDefault();

  const galleryId = document.getElementById('commentGalleryId').value;
  const name = document.getElementById('commentName').value;
  const comment = document.getElementById('commentText').value;

  try {
    const response = await fetch(`/gallery/${galleryId}/comment`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json',
      },
      body: JSON.stringify({ name, comment }),
    });

    const data = await response.json();

    if (data.success) {
      alert(data.message);
      document.getElementById('commentText').value = '';
      await loadComments(galleryId);
    } else if (data.errors) {
      alert('Error: ' + Object.values(data.errors).flat().join(', '));
    } else if (data.message) {
      alert(data.message);
    }
  } catch (error) {
    console.error('Error:', error);
    alert('Failed to post comment');
  }
});

// Open Share Menu
let currentShareGalleryId = null;

function openShareMenu(galleryId, event) {
  event.stopPropagation();
  currentShareGalleryId = galleryId;
  
  const popup = document.getElementById('sharePopup');
  popup.classList.add('active');
  
  setTimeout(() => {
    document.addEventListener('click', closeShareMenu);
  }, 100);
}

function closeShareMenu() {
  const popup = document.getElementById('sharePopup');
  popup.classList.remove('active');
  document.removeEventListener('click', closeShareMenu);
}

// Share Functions
async function recordShare(platform) {
  try {
    await fetch(`/api/gallery/${currentShareGalleryId}/share`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken
      },
      body: JSON.stringify({ platform })
    });
    updateTotalShares();
  } catch (error) {
    console.error('Error:', error);
  }
}

function shareToFacebook() {
  const url = window.location.origin + '/gallery/show/' + currentShareGalleryId;
  window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`, '_blank');
  recordShare('facebook');
  closeShareMenu();
}

function shareToTwitter() {
  const url = window.location.origin + '/gallery/show/' + currentShareGalleryId;
  const text = 'Check out this magical memory from Hogwarts!';
  window.open(`https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(text)}`, '_blank');
  recordShare('twitter');
  closeShareMenu();
}

function shareToWhatsApp() {
  const url = window.location.origin + '/gallery/show/' + currentShareGalleryId;
  const text = 'Check out this magical memory: ' + url;
  window.open(`https://wa.me/?text=${encodeURIComponent(text)}`, '_blank');
  recordShare('whatsapp');
  closeShareMenu();
}

function copyLink() {
  const url = window.location.origin + '/gallery/show/' + currentShareGalleryId;
  navigator.clipboard.writeText(url).then(() => {
    alert('Link copied to clipboard!');
    recordShare('copy');
    closeShareMenu();
  });
}

// Update Total Counters
function updateTotalLikes() {
  let total = 0;
  document.querySelectorAll('.like-count').forEach(el => {
    total += parseInt(el.textContent) || 0;
  });
  document.getElementById('total-likes').textContent = total;
}

function updateTotalComments() {
  let total = 0;
  document.querySelectorAll('.comment-count').forEach(el => {
    total += parseInt(el.textContent) || 0;
  });
  document.getElementById('total-comments').textContent = total;
}

function updateTotalShares() {
  let total = 0;
  document.querySelectorAll('.share-count').forEach(el => {
    total += parseInt(el.textContent) || 0;
  });
  document.getElementById('total-shares').textContent = total;
}

// Initialize counters on page load
document.addEventListener('DOMContentLoaded', function() {
  updateTotalLikes();
  updateTotalComments();
  updateTotalShares();
});

function updateModalLikeButton(galleryId) {
  const modalLikeBtn = document.getElementById('modalLikeBtn');
  modalLikeBtn.onclick = function(event) {
    toggleLike(galleryId, event);
  };
}
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@endsection