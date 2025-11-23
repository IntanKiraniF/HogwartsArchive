@extends('layouts.app')

@section('title', $jurusan->name . ' House')

@section('content')

<!-- NAVBAR -->
<nav class="hp-navbar">
  <div class="container d-flex justify-content-between align-items-center">
    <a href="{{ route('home') }}" class="hp-logo">
      <img src="{{ asset('images/harrypotter.png') }}" alt="Logo Hogwarts" class="logo-img">
    </a>
    <ul class="hp-menu d-flex list-unstyled mb-0">
      <li><a href="{{ route('news.index') }}">News</a></li>
      <li><a href="{{ route('jurusan.index') }}" class="active">Jurusan</a></li>
      <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
      <li><a href="{{ route('about.index') }}">Tentang Kami</a></li>
    </ul>
    <a href="{{ route('jurusan.index') }}" class="btn btn-back">
      <i class="bi bi-arrow-left me-2"></i>Back to Houses
    </a>
  </div>
</nav>

<!-- HERO HEADER - House Specific -->
<div class="hp-hero-header house-detail-hero {{ strtolower(str_replace(' ', '-', $jurusan->name)) }}-hero d-flex align-items-center">
    <div class="hp-hero-overlay"></div>
    <div class="house-pattern-bg"></div>
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content text-center">
                    <!-- House Emblem Large -->
                    <div class="house-emblem-large mb-4">
                        @if($jurusan->image)
                            <img src="{{ asset('uploads/jurusan/' . $jurusan->image) }}" alt="{{ $jurusan->name }}" class="emblem-img">
                        @else
                            <img src="{{ asset('images/default-logo.png') }}" alt="{{ $jurusan->name }}" class="emblem-img">
                        @endif
                    </div>
                    
                    <h1 class="hero-title house-title">{{ $jurusan->name }}</h1>
                    
                    @if($jurusan->category)
                        <div class="house-motto mb-4">
                            <span class="motto-text">{{ $jurusan->category->name }}</span>
                        </div>
                    @endif
                    
                    <!-- House Traits -->
                    <div class="house-traits">
                        @php
                            $houseTraits = [
                                'gryffindor' => ['🦁 Courage', '⚔️ Bravery', '🔥 Determination'],
                                'slytherin' => ['🐍 Ambition', '🎯 Cunning', '💎 Resourcefulness'],
                                'ravenclaw' => ['🦅 Wisdom', '📚 Intelligence', '✨ Creativity'],
                                'hufflepuff' => ['🦡 Loyalty', '🤝 Hard Work', '💛 Patience']
                            ];
                            $slug = strtolower(str_replace(' ', '-', $jurusan->name));
                            $traits = $houseTraits[$slug] ?? ['✨ Magic', '🎓 Knowledge', '🏰 Honor'];
                        @endphp
                        
                        @foreach($traits as $trait)
                            <span class="trait-badge">{{ $trait }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-stats">
                    <div class="stat-card">
                        <div class="stat-icon">🏆</div>
                        <div class="stat-info">
                            <h3 class="stat-number">{{ rand(100, 500) }}</h3>
                            <p class="stat-label">House Points</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">👥</div>
                        <div class="stat-info">
                            <h3 class="stat-number">{{ rand(50, 150) }}</h3>
                            <p class="stat-label">Members</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">⭐</div>
                        <div class="stat-info">
                            <h3 class="stat-number">{{ rand(5, 20) }}</h3>
                            <p class="stat-label">Achievements</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="magical-sparkles-hero">
        <div class="sparkle sparkle-1"></div>
        <div class="sparkle sparkle-2"></div>
        <div class="sparkle sparkle-3"></div>
        <div class="sparkle sparkle-4"></div>
        <div class="sparkle sparkle-5"></div>
        <div class="sparkle sparkle-6"></div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="hp-main-wrapper">
    
    <!-- ABOUT HOUSE SECTION -->
    <section class="hp-section house-about-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="section-card">
                        <h2 class="section-title text-center">About {{ $jurusan->name }} House</h2>
                        <div class="section-divider"></div>
                        
                        @if($jurusan->description)
                            <div class="house-description-full">
                                <p class="lead-text">{{ $jurusan->description }}</p>
                            </div>
                        @else
                            <p class="text-center text-muted">No description available for this house.</p>
                        @endif
                        
                        <!-- House Colors -->
                        <div class="house-colors mt-5">
                            <h4 class="text-center mb-4">House Colors</h4>
                            <div class="color-display">
                                @php
                                    $houseColors = [
                                        'gryffindor' => ['#740001', '#d3a625'],
                                        'slytherin' => ['#1a472a', '#5eb84b'],
                                        'ravenclaw' => ['#0e1a40', '#4b86b4'],
                                        'hufflepuff' => ['#ecb939', '#372e29']
                                    ];
                                    $slug = strtolower(str_replace(' ', '-', $jurusan->name));
                                    $colors = $houseColors[$slug] ?? ['#f5d547', '#1a1a1a'];
                                @endphp
                                
                                @foreach($colors as $color)
                                    <div class="color-box" style="background-color: {{ $color }};">
                                        <span class="color-code">{{ $color }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- FAMOUS MEMBERS SECTION -->
    <section class="hp-section famous-members-section">
        <div class="container">
            <h2 class="section-title text-center">Famous {{ $jurusan->name }} Members</h2>
            <div class="section-divider"></div>
            
            <div class="row g-4 mt-4">
                @php
                    $famousMembers = [
                        'gryffindor' => [
                            ['name' => 'Harry Potter', 'role' => 'The Boy Who Lived', 'icon' => '⚡'],
                            ['name' => 'Hermione Granger', 'role' => 'Brightest Witch', 'icon' => '📚'],
                            ['name' => 'Albus Dumbledore', 'role' => 'Headmaster', 'icon' => '🧙'],
                            ['name' => 'Minerva McGonagall', 'role' => 'Transfiguration Master', 'icon' => '🐱']
                        ],
                        'slytherin' => [
                            ['name' => 'Severus Snape', 'role' => 'Potions Master', 'icon' => '🧪'],
                            ['name' => 'Draco Malfoy', 'role' => 'Pure-Blood Wizard', 'icon' => '🐍'],
                            ['name' => 'Merlin', 'role' => 'Greatest Wizard', 'icon' => '✨'],
                            ['name' => 'Horace Slughorn', 'role' => 'Slug Club Master', 'icon' => '🎩']
                        ],
                        'ravenclaw' => [
                            ['name' => 'Luna Lovegood', 'role' => 'Eccentric Genius', 'icon' => '🌙'],
                            ['name' => 'Cho Chang', 'role' => 'Seeker', 'icon' => '🏆'],
                            ['name' => 'Filius Flitwick', 'role' => 'Charms Master', 'icon' => '🪄'],
                            ['name' => 'Garrick Ollivander', 'role' => 'Wandmaker', 'icon' => '🪵']
                        ],
                        'hufflepuff' => [
                            ['name' => 'Cedric Diggory', 'role' => 'Triwizard Champion', 'icon' => '🏅'],
                            ['name' => 'Newt Scamander', 'role' => 'Magizoologist', 'icon' => '🦎'],
                            ['name' => 'Nymphadora Tonks', 'role' => 'Auror & Metamorphmagus', 'icon' => '💫'],
                            ['name' => 'Pomona Sprout', 'role' => 'Herbology Master', 'icon' => '🌿']
                        ]
                    ];
                    $slug = strtolower(str_replace(' ', '-', $jurusan->name));
                    $members = $famousMembers[$slug] ?? [];
                @endphp
                
                @foreach($members as $member)
                <div class="col-md-6 col-lg-3">
                    <div class="member-card">
                        <div class="member-icon">{{ $member['icon'] }}</div>
                        <h4 class="member-name">{{ $member['name'] }}</h4>
                        <p class="member-role">{{ $member['role'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    
    <!-- HOUSE COMMON ROOM SECTION -->
    <section class="hp-section common-room-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="common-room-image">
                        @if($jurusan->image)
                            <img src="{{ asset('uploads/jurusan/' . $jurusan->image) }}" alt="{{ $jurusan->name }} Common Room" class="img-fluid rounded shadow-lg">
                        @else
                            <div class="placeholder-image">
                                <i class="bi bi-house-door fs-1"></i>
                                <p>Common Room</p>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="common-room-info">
                        <h2 class="section-title">{{ $jurusan->name }} Common Room</h2>
                        <div class="section-divider-left"></div>
                        
                        @php
                            $commonRoomInfo = [
                                'gryffindor' => 'The Gryffindor common room is a cozy, round room located in one of Hogwarts\' highest towers. It is decorated in shades of scarlet and gold, with squashy armchairs, tables, and a bulletin board where school notices, advertisements, etc. can be posted. A window looks out onto the Hogwarts grounds.',
                                'slytherin' => 'The Slytherin common room is a long, low underground room with rough stone walls and ceiling, located under the Hogwarts lake. It is furnished with elaborately carved chairs and a carved mantelpiece, and lit by lamps hanging on chains from the ceiling.',
                                'ravenclaw' => 'The Ravenclaw common room is a wide, circular room with graceful arched windows, hung with blue and bronze silks. The domed ceiling is painted with stars, and below the ceiling, a magnificent carpet covers most of the floor. Tables and bookcases line the walls.',
                                'hufflepuff' => 'The Hufflepuff common room is a welcoming, round, low-ceilinged room located in Hogwarts\' basements. It is decorated in the cheerful, earthy colors of yellow and black, and always feels sunny. Plants hang from the ceiling and sit on the windowsills.'
                            ];
                            $slug = strtolower(str_replace(' ', '-', $jurusan->name));
                            $roomInfo = $commonRoomInfo[$slug] ?? 'A magical place where house members gather and relax.';
                        @endphp
                        
                        <p class="common-room-desc">{{ $roomInfo }}</p>
                        
                        <div class="room-features mt-4">
                            <h5 class="mb-3">Features:</h5>
                            <ul class="feature-list">
                                <li><i class="bi bi-check-circle-fill me-2"></i>Cozy Fireplace</li>
                                <li><i class="bi bi-check-circle-fill me-2"></i>Study Areas</li>
                                <li><i class="bi bi-check-circle-fill me-2"></i>Comfortable Seating</li>
                                <li><i class="bi bi-check-circle-fill me-2"></i>House Notice Board</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- JOIN HOUSE CTA -->
    <section class="hp-section join-house-section text-center">
        <div class="container">
            <div class="join-card">
                <h2 class="join-title">Ready to Join {{ $jurusan->name }}?</h2>
                <p class="join-description">Embrace the values of {{ $jurusan->name }} and become part of our legendary house legacy!</p>
                <div class="cta-buttons">
                    <a href="{{ route('jurusan.index') }}" class="btn btn-magical btn-primary">
                        <i class="bi bi-arrow-left me-2"></i>Explore Other Houses
                    </a>
                    <button class="btn btn-magical btn-secondary" onclick="alert('🎉 Welcome to {{ $jurusan->name }} House! Your journey begins now.')">
                        <i class="bi bi-check-circle me-2"></i>Join {{ $jurusan->name }}
                    </button>
                </div>
            </div>
        </div>
    </section>

</div>

<style>
/* Import Font */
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
  
  --gryffindor-primary: #740001;
  --gryffindor-secondary: #d3a625;
  
  --slytherin-primary: #1a472a;
  --slytherin-secondary: #5eb84b;
  
  --ravenclaw-primary: #0e1a40;
  --ravenclaw-secondary: #4b86b4;
  
  --hufflepuff-primary: #ecb939;
  --hufflepuff-secondary: #372e29;
}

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

/* MAIN WRAPPER */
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
  min-height: 100vh;
}

/* NAVBAR */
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

.btn-back {
  background: rgba(245, 213, 71, 0.1);
  border: 2px solid var(--primary-gold);
  color: var(--primary-gold);
  padding: 8px 20px;
  border-radius: 25px;
  font-family: 'Cinzel', serif;
  text-decoration: none;
  transition: all 0.3s ease;
  font-size: 0.95rem;
  font-weight: 600;
}

.btn-back:hover {
  background: var(--primary-gold);
  color: var(--deep-black);
  transform: translateY(-2px);
}

/* HERO HEADER - House Specific */
.hp-hero-header.house-detail-hero {
  min-height: 80vh;
  background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 50%, #16213e 100%);
  position: relative;
  display: flex;
  align-items: center;
  padding: 120px 0 80px;
  overflow: hidden;
}

/* House-specific hero backgrounds */
.gryffindor-hero {
  background: linear-gradient(135deg, #2d0000 0%, #740001 50%, #d3a625 100%);
}

.slytherin-hero {
  background: linear-gradient(135deg, #0d1f0f 0%, #1a472a 50%, #2d5016 100%);
}

.ravenclaw-hero {
  background: linear-gradient(135deg, #050d1f 0%, #0e1a40 50%, #4b86b4 100%);
}

.hufflepuff-hero {
  background: linear-gradient(135deg, #2d2416 0%, #372e29 50%, #ecb939 100%);
}

.hp-hero-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.4);
  z-index: 1;
}

.house-pattern-bg {
  position: absolute;
  inset: 0;
  background-image: 
    radial-gradient(2px 2px at 20px 30px, rgba(245, 213, 71, 0.2), transparent),
    radial-gradient(2px 2px at 60px 70px, rgba(255, 255, 255, 0.1), transparent);
  background-repeat: repeat;
  background-size: 100px 100px;
  animation: patternMove 20s linear infinite;
  z-index: 2;
}

@keyframes patternMove {
  0% { background-position: 0 0; }
  100% { background-position: 100px 100px; }
}

.hp-hero-header .container,
.hp-hero-header .row {
  position: relative;
  z-index: 3;
}

/* House Emblem Large */
.house-emblem-large {
  animation: floatEmblem 4s ease-in-out infinite;
}

.emblem-img {
  width: 180px;
  height: 180px;
  border-radius: 50%;
  border: 5px solid rgba(245, 213, 71, 0.6);
  box-shadow: 0 0 50px rgba(245, 213, 71, 0.8);
  object-fit: cover;
  filter: brightness(1.1);
}

@keyframes floatEmblem {
  0%, 100% { transform: translateY(0) scale(1); }
  50% { transform: translateY(-15px) scale(1.05); }
}

.house-title {
  font-family: 'Cinzel', serif;
  font-size: clamp(2.5rem, 5vw, 4rem);
  font-weight: 700;
  color: var(--primary-gold);
  margin-bottom: 1rem;
  text-shadow: 
    0 0 30px rgba(245, 213, 71, 0.8),
    2px 2px 4px rgba(0, 0, 0, 0.8);
  animation: titleGlow 3s ease-in-out infinite alternate;
}

@keyframes titleGlow {
  0% { 
    text-shadow: 
      0 0 30px rgba(245, 213, 71, 0.6),
      2px 2px 4px rgba(0, 0, 0, 0.8);
  }
  100% { 
    text-shadow: 
      0 0 50px rgba(245, 213, 71, 1),
      2px 2px 4px rgba(0, 0, 0, 0.8);
  }
}

.house-motto {
  margin-bottom: 2rem;
}

.motto-text {
  background: rgba(245, 213, 71, 0.2);
  padding: 10px 30px;
  border-radius: 50px;
  border: 2px solid rgba(245, 213, 71, 0.5);
  font-family: 'Cinzel', serif;
  font-size: 1.1rem;
  color: rgba(255, 255, 255, 0.95);
  display: inline-block;
  backdrop-filter: blur(10px);
}

.house-traits {
  display: flex;
  gap: 15px;
  justify-content: center;
  flex-wrap: wrap;
}

.trait-badge {
  background: rgba(0, 0, 0, 0.6);
  padding: 8px 20px;
  border-radius: 25px;
  border: 1px solid rgba(245, 213, 71, 0.4);
  font-size: 0.95rem;
  color: rgba(255, 255, 255, 0.9);
  backdrop-filter: blur(10px);
  transition: all 0.3s ease;
}

.trait-badge:hover {
  background: rgba(245, 213, 71, 0.2);
  border-color: var(--primary-gold);
  transform: translateY(-3px);
}

/* Hero Stats */
.hero-stats {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.stat-card {
  background: rgba(0, 0, 0, 0.6);
  border: 2px solid rgba(245, 213, 71, 0.3);
  border-radius: 15px;
  padding: 20px;
  display: flex;
  align-items: center;
  gap: 20px;
  backdrop-filter: blur(10px);
  transition: all 0.3s ease;
}

.stat-card:hover {
  background: rgba(245, 213, 71, 0.1);
  border-color: var(--primary-gold);
  transform: translateX(10px);
}

.stat-icon {
  font-size: 3rem;
  line-height: 1;
}

.stat-number {
  font-family: 'Cinzel', serif;
  font-size: 2.5rem;
  font-weight: 700;
  color: var(--primary-gold);
  margin-bottom: 0;
  line-height: 1;
}

.stat-label {
  font-size: 1rem;
  color: rgba(255, 255, 255, 0.8);
  margin-bottom: 0;
}

/* Magical Sparkles */
.magical-sparkles-hero {
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 2;
}

.sparkle {
  position: absolute;
  width: 8px;
  height: 8px;
  background: radial-gradient(circle, var(--primary-gold), transparent);
  border-radius: 50%;
  animation: sparkleFloat 3s ease-in-out infinite;
}

.sparkle-1 { top: 10%; left: 10%; animation-delay: 0s; }
.sparkle-2 { top: 20%; right: 15%; animation-delay: 0.5s; }
.sparkle-3 { top: 60%; left: 20%; animation-delay: 1s; }
.sparkle-4 { top: 80%; right: 25%; animation-delay: 1.5s; }
.sparkle-5 { top: 40%; left: 70%; animation-delay: 2s; }
.sparkle-6 { top: 70%; right: 40%; animation-delay: 2.5s; }

@keyframes sparkleFloat {
  0%, 100% {
    transform: translateY(0) scale(1);
    opacity: 0.3;
  }
  50% {
    transform: translateY(-30px) scale(1.5);
    opacity: 1;
  }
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
  margin-bottom: 1rem;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
}

.section-divider {
  width: 100px;
  height: 3px;
  background: linear-gradient(45deg, var(--primary-gold), var(--magical-purple));
  margin: 0 auto 2rem;
}

.section-divider-left {
  width: 100px;
  height: 3px;
  background: linear-gradient(45deg, var(--primary-gold), var(--magical-purple));
  margin-bottom: 2rem;
}

.section-card {
  background: rgba(0, 0, 0, 0.6);
  border: 2px solid rgba(245, 213, 71, 0.3);
  border-radius: 20px;
  padding: 40px;
  backdrop-filter: blur(10px);
}

/* House About Section */
.house-about-section {
  background: rgba(17, 17, 17, 0.8);
  backdrop-filter: blur(5px);
}

.lead-text {
  font-size: 1.2rem;
  line-height: 1.8;
  color: rgba(255, 255, 255, 0.9);
  text-align: justify;
}

.house-colors h4 {
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
  font-size: 1.5rem;
}

.color-display {
  display: flex;
  gap: 20px;
  justify-content: center;
  flex-wrap: wrap;
}

.color-box {
  width: 150px;
  height: 150px;
  border-radius: 15px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 3px solid rgba(245, 213, 71, 0.5);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.color-box:hover {
  transform: scale(1.1);
  border-color: var(--primary-gold);
}

.color-code {
  color: white;
  font-weight: 600;
  text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8);
  font-family: 'Courier New', monospace;
  font-size: 1.1rem;
}

/* Famous Members Section */
.famous-members-section {
  background: rgba(26, 26, 26, 0.9);
}

.member-card {
  background: rgba(0, 0, 0, 0.6);
  border: 2px solid rgba(245, 213, 71, 0.3);
  border-radius: 15px;
  padding: 30px 20px;
  text-align: center;
  transition: all 0.3s ease;
  backdrop-filter: blur(10px);
  height: 100%;
}

.member-card:hover {
  background: rgba(245, 213, 71, 0.1);
  border-color: var(--primary-gold);
  transform: translateY(-10px);
}

.member-icon {
  font-size: 3rem;
  margin-bottom: 15px;
}

.member-name {
  font-family: 'Cinzel', serif;
  color: var(--primary-gold);
  font-size: 1.3rem;
  margin-bottom: 10px;
}

.member-role {
  color: rgba(255, 255, 255, 0.8);
  font-size: 0.95rem;
}

/* Common Room Section */
.common-room-section {
  background: rgba(17, 17, 17, 0.8);
}

.common-room-image img {
  width: 100%;
  border-radius: 20px;
  border: 3px solid rgba(245, 213, 71, 0.4);
}

.placeholder-image {
  width: 100%;
  aspect-ratio: 4/3;
  background: rgba(0, 0, 0, 0.6);
  border: 2px dashed rgba(245, 213, 71, 0.3);
  border-radius: 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  color: rgba(245, 213, 71, 0.5);
}

.common-room-desc {
  font-size: 1.1rem;
  line-height: 1.8;
  color: rgba(255, 255, 255, 0.9);
  text-align: justify;
}

.room-features h5 {
  color: var(--primary-gold);
  font-family: 'Cinzel', serif;
}

.feature-list {
  list-style: none;
  padding: 0;
}

.feature-list li {
  padding: 8px 0;
  color: rgba(255, 255, 255, 0.85);
  font-size: 1.05rem;
}

.feature-list i {
  color: var(--primary-gold);
}

/* Join House Section */
.join-house-section {
  background: rgba(26, 26, 26, 0.9);
}

.join-card {
  background: rgba(0, 0, 0, 0.6);
  border: 2px solid rgba(245, 213, 71, 0.3);
  border-radius: 20px;
  padding: 50px 40px;
  backdrop-filter: blur(10px);
  max-width: 800px;
  margin: 0 auto;
}

.join-title {
  font-family: 'Cinzel', serif;
  color: var(--primary-gold);
  font-size: 2.5rem;
  margin-bottom: 20px;
}

.join-description {
  font-size: 1.2rem;
  color: rgba(255, 255, 255, 0.9);
  margin-bottom: 30px;
}

.cta-buttons {
  display: flex;
  gap: 20px;
  justify-content: center;
  flex-wrap: wrap;
}

.btn-magical {
  font-family: 'Cinzel', serif;
  font-weight: 600;
  padding: 12px 30px;
  border-radius: 30px;
  text-decoration: none;
  transition: all 0.4s ease;
  border: 2px solid transparent;
  font-size: 1.05rem;
}

.btn-magical.btn-primary {
  background: linear-gradient(45deg, var(--primary-gold), #ffd700);
  color: var(--deep-black);
  border-color: var(--primary-gold);
}

.btn-magical.btn-primary:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 35px rgba(245, 213, 71, 0.5);
  color: var(--deep-black);
}

.btn-magical.btn-secondary {
  background: transparent;
  color: var(--primary-gold);
  border-color: var(--primary-gold);
}

.btn-magical.btn-secondary:hover {
  background: var(--primary-gold);
  color: var(--deep-black);
  transform: translateY(-3px);
}

/* RESPONSIVE */
@media (max-width: 992px) {
  .hp-menu {
    display: none;
  }
  
  .house-title {
    font-size: 2rem;
  }
  
  .emblem-img {
    width: 150px;
    height: 150px;
  }
  
  .hero-stats {
    margin-top: 2rem;
  }
}

@media (max-width: 768px) {
  .hp-hero-header.house-detail-hero {
    min-height: 70vh;
    padding: 100px 0 60px;
  }
  
  .house-title {
    font-size: 1.8rem;
  }
  
  .emblem-img {
    width: 120px;
    height: 120px;
  }
  
  .section-title {
    font-size: 2rem;
  }
  
  .section-card {
    padding: 25px;
  }
  
  .join-card {
    padding: 30px 20px;
  }
  
  .join-title {
    font-size: 2rem;
  }
}

@media (max-width: 576px) {
  .hp-navbar {
    padding: 10px 0;
  }
  
  .hp-logo img {
    height: 40px;
  }
  
  .btn-back {
    font-size: 0.85rem;
    padding: 6px 15px;
  }
  
  .house-title {
    font-size: 1.5rem;
  }
  
  .emblem-img {
    width: 100px;
    height: 100px;
  }
  
  .stat-number {
    font-size: 2rem;
  }
  
  .section-title {
    font-size: 1.8rem;
  }
  
  .cta-buttons {
    flex-direction: column;
  }
  
  .btn-magical {
    width: 100%;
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