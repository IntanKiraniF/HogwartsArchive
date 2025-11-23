@extends('layouts.app')
@section('title', '| Daily Prophet News')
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
        <input type="hidden" name="scope" value="posts">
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
                        <i class="bi bi-newspaper display-1 text-warning"></i>
                    </div>
                    <h1 class="hero-title">The Daily Prophet</h1>
                    <p class="hero-subtitle">Berita terkini dari dunia sihir Hogwarts. Ikuti perkembangan terbaru, peristiwa menarik, dan cerita inspiratif dari komunitas kami.</p>
                    <div class="hero-buttons">
                        <a href="{{ route('gallery.index') }}" class="btn btn-magical btn-primary">
                            <i class="bi bi-images me-2"></i>Lihat Gallery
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

  <!-- NEWS STATS -->
  <section class="hp-section hp-bg-section">
    <div class="container">
      <div class="section-icon mb-3 text-center">
        <i class="bi bi-bar-chart-fill text-warning fs-1"></i>
      </div>
      <h2 class="section-title text-center">News Statistics</h2>
      <div class="row text-center g-4">
        <div class="col-6 col-md-3">
          <div class="stat-item">
            <i class="bi bi-journal-text text-warning fs-3"></i>
            <h4 class="text-warning mt-2">{{ $news->total() ?? 0 }}</h4>
            <p class="text-light small">Articles</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="stat-item">
            <i class="bi bi-clock-history text-warning fs-3"></i>
            <h4 class="text-warning mt-2">{{ $news->count() ?? 0 }}</h4>
            <p class="text-light small">This Page</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="stat-item">
            <i class="bi bi-calendar-check text-warning fs-3"></i>
            <h4 class="text-warning mt-2">{{ date('Y') }}</h4>
            <p class="text-light small">Current Year</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="stat-item">
            <i class="bi bi-star-fill text-warning fs-3"></i>
            <h4 class="text-warning mt-2">Latest</h4>
            <p class="text-light small">Updates</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- NEWS GRID -->
  <section class="hp-section hp-bg-section-dark">
    <div class="container">
      <h2 class="section-title text-center mb-5">
        <i class="bi bi-star-fill text-warning me-3"></i>
        Latest Magical News
        <i class="bi bi-star-fill text-warning ms-3"></i>
      </h2>

      <!-- News Grid -->
      <div class="hp-news-grid" id="news-grid">
        @if(isset($news) && $news->count() > 0)
          @foreach($news as $index => $article)
            <div class="news-item" data-news-id="{{ $article->id }}">
              <div class="hp-news-card">
                <!-- Image Section -->
                <div class="news-image-container">
                  @if($article->featured_image)
                    <img src="{{ asset('storage/' . $article->featured_image) }}" 
                         alt="{{ $article->title }}" 
                         class="news-image"
                         loading="lazy">
                  @else
                    <div class="news-placeholder">
                      <i class="bi bi-newspaper"></i>
                    </div>
                  @endif
                  
                  <!-- Date Badge -->
                  <div class="news-date-badge">
                    <div class="date-day">{{ $article->created_at->format('d') }}</div>
                    <div class="date-month">{{ $article->created_at->format('M') }}</div>
                  </div>
                </div>

                <!-- Content Section -->
                <div class="news-content">
                  <h3 class="news-title">{{ $article->title }}</h3>
                  
                  <div class="news-meta">
                    <span class="meta-item">
                      <i class="bi bi-calendar"></i>
                      {{ $article->created_at->format('M d, Y') }}
                    </span>
                    <span class="meta-item">
                      <i class="bi bi-clock"></i>
                      {{ $article->created_at->diffForHumans() }}
                    </span>
                  </div>

                  <div class="news-excerpt">
                    {{ Str::limit(strip_tags($article->content), 150) }}
                  </div>

                  <!-- Read More Button -->
                  <button class="btn-read-more" onclick="openNewsModal({{ $article->id }})">
                    <i class="bi bi-book-half me-2"></i>
                    Baca Selengkapnya
                    <i class="bi bi-arrow-right ms-2"></i>
                  </button>
                </div>
              </div>
            </div>
          @endforeach
        @else
          <div class="col-12">
            <div class="empty-news">
              <i class="bi bi-emoji-frown display-1"></i>
              <h4>Belum ada berita tersedia...</h4>
              <p>Nantikan berita terbaru dari Daily Prophet!</p>
            </div>
          </div>
        @endif
      </div>

      <!-- Pagination -->
      @if(isset($news) && $news->hasPages())
        <div class="text-center mt-5">
          <div class="hp-pagination">
            {{ $news->links() }}
          </div>
        </div>
      @endif
    </div>
  </section>

</div>

<!-- NEWS DETAIL MODAL -->
<div class="modal fade" id="newsModal" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content hp-modal">
      <div class="modal-header">
        <h5 class="modal-title" id="newsModalTitle">News Detail</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="news-detail-container">
          <!-- Featured Image -->
          <div class="news-detail-image mb-4">
            <img id="modalNewsImage" src="" alt="" class="img-fluid rounded">
          </div>

          <!-- Article Meta -->
          <div class="news-detail-meta mb-4">
            <span class="meta-badge">
              <i class="bi bi-calendar"></i>
              <span id="modalNewsDate"></span>
            </span>
            <span class="meta-badge">
              <i class="bi bi-clock"></i>
              <span id="modalNewsTime"></span>
            </span>
          </div>

          <!-- Article Content -->
          <div class="news-detail-content">
            <div id="modalNewsContent" class="article-content"></div>
          </div>

          <!-- Share Section -->
          <div class="news-share-section mt-5">
            <h6 class="share-title">
              <i class="bi bi-share"></i>
              Bagikan Artikel Ini
            </h6>
            <div class="share-buttons-group">
              <button class="share-btn-social facebook" onclick="shareNewsToFacebook()">
                <i class="bi bi-facebook"></i>
                <span>Facebook</span>
              </button>
              <button class="share-btn-social twitter" onclick="shareNewsToTwitter()">
                <i class="bi bi-twitter"></i>
                <span>Twitter</span>
              </button>
              <button class="share-btn-social whatsapp" onclick="shareNewsToWhatsApp()">
                <i class="bi bi-whatsapp"></i>
                <span>WhatsApp</span>
              </button>
              <button class="share-btn-social copy" onclick="copyNewsLink()">
                <i class="bi bi-link-45deg"></i>
                <span>Copy Link</span>
              </button>
            </div>
          </div>
        </div>
      </div>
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

.date-month {
  font-size: 0.75rem;
  color: var(--light-text);
  text-transform: uppercase;
  letter-spacing: 1px;
}

/* News Content */
.news-content {
  padding: 1.5rem;
  flex: 1;
  display: flex;
  flex-direction: column;
}

.news-title {
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
  font-size: 1.3rem;
  font-weight: 600;
  margin-bottom: 1rem;
  line-height: 1.4;
  transition: color 0.3s ease;
}

.hp-news-card:hover .news-title {
  color: #ffd700;
}

.news-meta {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
  margin-bottom: 1rem;
  padding-bottom: 1rem;
  border-bottom: 1px solid rgba(245, 213, 71, 0.2);
}

.meta-item {
  color: rgba(255, 255, 255, 0.7);
  font-size: 0.85rem;
  display: flex;
  align-items: center;
  gap: 5px;
}

.meta-item i {
  color: var(--primary-gold);
}

.news-excerpt {
  color: rgba(255, 255, 255, 0.8);
  line-height: 1.6;
  margin-bottom: 1.5rem;
  flex: 1;
}

/* Read More Button */
.btn-read-more {
  background: linear-gradient(45deg, var(--primary-gold), var(--dark-gold));
  border: none;
  border-radius: 25px;
  padding: 10px 25px;
  color: var(--deep-black);
  font-family: 'Cinzel', serif;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 5px;
  width: 100%;
}

.btn-read-more:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(245, 213, 71, 0.4);
  background: linear-gradient(45deg, #ffd700, var(--primary-gold));
}

/* Empty News */
.empty-news {
  text-align: center;
  padding: 4rem 0;
  color: rgba(245, 213, 71, 0.6);
}

.empty-news i {
  color: rgba(245, 213, 71, 0.4);
  margin-bottom: 1rem;
}

/* MODAL STYLES */
.hp-modal {
  background: linear-gradient(135deg, var(--deep-black), var(--dark-gray));
  border: 2px solid var(--primary-gold);
  border-radius: 15px;
  color: var(--light-text);
}

.hp-modal .modal-header {
  border-bottom: 1px solid rgba(245, 213, 71, 0.3);
  padding: 1.5rem;
}

.hp-modal .modal-title {
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
  font-size: 1.5rem;
  font-weight: 600;
}

.hp-modal .modal-body {
  padding: 2rem;
}

/* News Detail Container */
.news-detail-container {
  max-width: 900px;
  margin: 0 auto;
}

.news-detail-image img {
  width: 100%;
  border-radius: 15px;
  border: 2px solid rgba(245, 213, 71, 0.3);
}

.news-detail-meta {
  display: flex;
  gap: 1.5rem;
  flex-wrap: wrap;
  padding: 1rem 0;
  border-bottom: 2px solid rgba(245, 213, 71, 0.2);
}

.meta-badge {
  background: rgba(245, 213, 71, 0.1);
  border: 1px solid rgba(245, 213, 71, 0.3);
  border-radius: 20px;
  padding: 8px 15px;
  color: var(--primary-gold);
  font-size: 0.9rem;
  display: flex;
  align-items: center;
  gap: 8px;
}

.meta-badge i {
  font-size: 1rem;
}

/* Article Content */
.article-content {
  color: var(--light-text);
  line-height: 1.8;
  font-size: 1.05rem;
}

.article-content p {
  margin-bottom: 1.5rem;
}

.article-content h1,
.article-content h2,
.article-content h3,
.article-content h4,
.article-content h5,
.article-content h6 {
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
  margin-top: 2rem;
  margin-bottom: 1rem;
}

.article-content ul,
.article-content ol {
  margin-bottom: 1.5rem;
  padding-left: 2rem;
}

.article-content li {
  margin-bottom: 0.5rem;
}

.article-content img {
  max-width: 100%;
  height: auto;
  border-radius: 10px;
  margin: 1.5rem 0;
}

.article-content blockquote {
  border-left: 4px solid var(--primary-gold);
  padding-left: 1.5rem;
  margin: 1.5rem 0;
  font-style: italic;
  color: rgba(255, 255, 255, 0.8);
}

/* Share Section */
.news-share-section {
  background: rgba(255, 255, 255, 0.05);
  border-radius: 15px;
  padding: 2rem;
  border: 1px solid rgba(245, 213, 71, 0.2);
}

.share-title {
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
  font-size: 1.2rem;
  margin-bottom: 1.5rem;
  display: flex;
  align-items: center;
  gap: 10px;
}

.share-buttons-group {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
  gap: 1rem;
}

.share-btn-social {
  padding: 12px 20px;
  border-radius: 10px;
  border: 2px solid rgba(245, 213, 71, 0.3);
  background: rgba(255, 255, 255, 0.05);
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
}

.share-btn-social i {
  font-size: 1.2rem;
}

.share-btn-social:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(245, 213, 71, 0.3);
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

/* PAGINATION */
.hp-pagination {
  display: flex;
  justify-content: center;
  gap: 10px;
}

/* RESPONSIVE */
@media (max-width: 992px) {
  .hp-menu { display: none; }
  .hp-news-grid { grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); }
}

@media (max-width: 768px) {
  .hp-search-form { display: none; }
  .hp-news-grid { 
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); 
    gap: 1.5rem; 
  }
  .hero-title { font-size: 2rem; }
  .stat-item { padding: 1rem; }
  .stat-item h4 { font-size: 1.5rem; }
  .news-image-container { height: 200px; }
  .share-buttons-group {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 576px) {
  .hp-news-grid { grid-template-columns: 1fr; }
  .news-image-container { height: 220px; }
  .hero-icon i { font-size: 3rem; }
  .section-title { font-size: 1.8rem; }
  .hero-buttons {
    flex-direction: column;
    align-items: center;
  }
  .btn-magical {
    width: 100%;
    max-width: 300px;
  }
  .news-detail-meta {
    flex-direction: column;
    gap: 0.5rem;
  }
  .share-buttons-group {
    grid-template-columns: 1fr;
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

// Base URL untuk halaman news (web route), dipakai untuk AJAX & share
const newsBaseUrl = "{{ url('news') }}";

// Store current news data for modal
let currentNewsData = null;

// Open News Modal
function openNewsModal(newsId) {
  const newsItem = document.querySelector(`[data-news-id="${newsId}"]`);
  
  if (newsItem) {
    const card = newsItem.querySelector('.hp-news-card');
    const image = card.querySelector('.news-image');
    const placeholder = card.querySelector('.news-placeholder');
    const title = card.querySelector('.news-title').textContent;
    const dateText = card.querySelector('.meta-item:first-child').textContent.trim();
    const timeText = card.querySelector('.meta-item:last-child').textContent.trim();
    const excerpt = card.querySelector('.news-excerpt').textContent;
    
    // Set modal data
    document.getElementById('newsModalTitle').textContent = title;
    document.getElementById('modalNewsDate').textContent = dateText.replace(/.*\s+/, '');
    document.getElementById('modalNewsTime').textContent = timeText.replace(/.*\s+/, '');
    
    // Set image
    const modalImage = document.getElementById('modalNewsImage');
    if (image) {
      modalImage.src = image.src;
      modalImage.alt = title;
      modalImage.style.display = 'block';
    } else {
      modalImage.style.display = 'none';
    }
    
    // Fetch full content via AJAX
    fetchNewsContent(newsId);
    
    // Store for sharing
    currentNewsData = {
      id: newsId,
      title: title
    };
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('newsModal'));
    modal.show();
  }
}

// Fetch News Content
async function fetchNewsContent(newsId) {
  const contentEl = document.getElementById('modalNewsContent');
  try {
    // Panggil route web /news/{id}?ajax=1 agar controller mengembalikan JSON
    const url = `${newsBaseUrl}/${newsId}?ajax=1`;
    const response = await fetch(url);

    if (!response.ok) {
      const errorText = await response.text();
      console.error('Gagal memuat konten berita. Status:', response.status, errorText);
      contentEl.innerHTML = '<p>Gagal memuat konten berita.</p>';
      return;
    }

    const data = await response.json();
    
    if (data.success) {
      contentEl.innerHTML = data.content;
    } else {
      console.error('Respon news AJAX mengembalikan gagal:', data);
      contentEl.innerHTML = '<p>Gagal memuat konten berita.</p>';
    }
  } catch (error) {
    console.error('Error fetching news content:', error);
    contentEl.innerHTML = '<p>Terjadi kesalahan saat memuat konten.</p>';
  }
}

// Share Functions
function shareNewsToFacebook() {
  if (!currentNewsData) return;
  
  const url = `${newsBaseUrl}/${currentNewsData.id}`;

  window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`, '_blank', 'width=600,height=400');
}

function shareNewsToTwitter() {
  if (!currentNewsData) return;
  
  const url = `${newsBaseUrl}/${currentNewsData.id}`;

  const text = currentNewsData.title + ' - Daily Prophet';
  window.open(`https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(text)}`, '_blank', 'width=600,height=400');
}

function shareNewsToWhatsApp() {
  if (!currentNewsData) return;
  
  const url = `${newsBaseUrl}/${currentNewsData.id}`;

  const text = `${currentNewsData.title}\n\nBaca selengkapnya: ${url}`;
  window.open(`https://wa.me/?text=${encodeURIComponent(text)}`, '_blank');
}

function copyNewsLink() {
  if (!currentNewsData) return;
  
  const url = `${newsBaseUrl}/${currentNewsData.id}`;

  
  navigator.clipboard.writeText(url).then(() => {
    // Create temporary notification
    const notification = document.createElement('div');
    notification.textContent = '✓ Link berhasil disalin!';
    notification.style.cssText = `
      position: fixed;
      top: 20px;
      right: 20px;
      background: linear-gradient(45deg, var(--primary-gold), #ffd700);
      color: var(--deep-black);
      padding: 15px 25px;
      border-radius: 10px;
      font-family: 'Cinzel', serif;
      font-weight: 600;
      z-index: 10001;
      box-shadow: 0 10px 30px rgba(245, 213, 71, 0.4);
      animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
      notification.style.animation = 'slideOut 0.3s ease';
      setTimeout(() => notification.remove(), 300);
    }, 2000);
  }).catch(err => {
    console.error('Failed to copy link:', err);
    alert('Gagal menyalin link. Silakan coba lagi.');
  });
}

// Add animation styles
const style = document.createElement('style');
style.textContent = `
  @keyframes slideIn {
    from {
      transform: translateX(400px);
      opacity: 0;
    }
    to {
      transform: translateX(0);
      opacity: 1;
    }
  }
  
  @keyframes slideOut {
    from {
      transform: translateX(0);
      opacity: 1;
    }
    to {
      transform: translateX(400px);
      opacity: 0;
    }
  }
`;
document.head.appendChild(style);

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
  console.log('News page loaded successfully');
});
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



<style>
  {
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

/* NEWS GRID */
.hp-news-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
  gap: 2rem;
}

.news-item {
  position: relative;
  animation: fadeIn 0.6s ease forwards;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

.hp-news-card {
  position: relative;
  border-radius: 15px;
  overflow: hidden;
  background: rgba(17, 17, 17, 0.9);
  border: 2px solid rgba(245, 213, 71, 0.3);
  transition: all 0.4s ease;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
  height: 100%;
  display: flex;
  flex-direction: column;
}

.hp-news-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 20px 40px rgba(245, 213, 71, 0.4);
  border-color: var(--primary-gold);
}

/* News Image */
.news-image-container {
  position: relative;
  width: 100%;
  height: 220px;
  overflow: hidden;
}

.news-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.4s ease;
}

.hp-news-card:hover .news-image {
  transform: scale(1.1);
}

.news-placeholder {
  width: 100%;
  height: 100%;
  background: linear-gradient(135deg, rgba(245, 213, 71, 0.1), rgba(106, 76, 147, 0.1));
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 4rem;
  color: rgba(245, 213, 71, 0.3);
}

/* Date Badge */
.news-date-badge {
  position: absolute;
  top: 15px;
  right: 15px;
  background: rgba(12, 12, 12, 0.9);
  border: 2px solid var(--primary-gold);
  border-radius: 10px;
  padding: 8px 12px;
  text-align: center;
  backdrop-filter: blur(10px);
}

.date-day {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--primary-gold);
  line-height: 1;
  font-family: 'Cinzel', serif;
}
</style>
@endsection