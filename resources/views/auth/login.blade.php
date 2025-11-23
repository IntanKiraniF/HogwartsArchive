@extends('layouts.app')

@section('title', '| Login')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap');

    body {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        font-family: 'Inter', sans-serif;
        min-height: 100vh;
        margin: 0;
        padding: 0;
    }

    /* Subtle background pattern */
    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: 
            radial-gradient(circle at 25% 25%, rgba(255, 255, 255, 0.02) 0%, transparent 50%),
            radial-gradient(circle at 75% 75%, rgba(255, 255, 255, 0.02) 0%, transparent 50%);
        z-index: -1;
    }

    /* Navbar Styling */
    .navbar {
        background: rgba(26, 26, 46, 0.95) !important;
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding: 1rem 0;
    }

    .navbar-brand {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        font-size: 1.5rem;
        color: #ffffff !important;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
    }

    .navbar-brand:hover {
        color: #e8e8e8 !important;
    }

    .hogwarts-logo {
        width: 40px;
        height: 40px;
        object-fit: contain;
        filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.3));
        transition: transform 0.3s ease;
    }

    .navbar-brand:hover .hogwarts-logo {
        transform: scale(1.05);
    }

    /* Main Content */
    .login-container {
        min-height: calc(100vh - 80px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 6rem 0 2rem;
    }

    .login-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        box-shadow: 
            0 8px 32px rgba(0, 0, 0, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.1);
        overflow: hidden;
        max-width: 420px;
        width: 100%;
        margin: 0 1rem;
    }

    .card-header-elegant {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.05) 0%, rgba(255, 255, 255, 0.02) 100%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding: 2rem;
        text-align: center;
    }

    .login-title {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        font-size: 1.75rem;
        color: #ffffff;
        margin-bottom: 0.5rem;
        letter-spacing: -0.025em;
    }

    .login-subtitle {
        font-family: 'Inter', sans-serif;
        font-weight: 300;
        font-size: 0.95rem;
        color: rgba(255, 255, 255, 0.7);
        margin: 0;
    }

    .card-body-elegant {
        padding: 2rem;
    }

    /* Form Styling */
    .form-label-elegant {
        color: rgba(255, 255, 255, 0.9);
        font-family: 'Inter', sans-serif;
        font-weight: 500;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
        display: block;
    }

    .form-control-elegant {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 8px;
        color: #ffffff;
        font-size: 0.95rem;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        width: 100%;
        font-family: 'Inter', sans-serif;
    }

    .form-control-elegant:focus {
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(255, 255, 255, 0.3);
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
        color: #ffffff;
        outline: none;
    }

    .form-control-elegant::placeholder {
        color: rgba(255, 255, 255, 0.5);
        font-weight: 300;
    }

    /* Button Styling */
    .btn-elegant {
        background: linear-gradient(135deg, #d4af37 0%, #b8860b 100%);
        border: none;
        color: #1a1a2e;
        font-family: 'Inter', sans-serif;
        font-weight: 600;
        font-size: 0.95rem;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        transition: all 0.3s ease;
        width: 100%;
        position: relative;
        overflow: hidden;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-elegant::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: all 0.5s;
    }

    .btn-elegant:hover {
        background: linear-gradient(135deg, #b8860b 0%, #d4af37 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
        color: #1a1a2e;
    }

    .btn-elegant:hover::before {
        left: 100%;
    }

    .btn-elegant:active {
        transform: translateY(0);
    }

    .btn-elegant:focus {
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.3);
        color: #ffffff;
    }

    /* Alert Styling */
    .alert-elegant {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.3);
        border-radius: 8px;
        color: #fca5a5;
        padding: 1rem;
        margin-bottom: 1.5rem;
        backdrop-filter: blur(10px);
    }

    .alert-elegant .alert-title {
        font-weight: 500;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .alert-elegant ul {
        margin: 0;
        padding-left: 1.2rem;
    }

    .alert-elegant li {
        margin-bottom: 0.25rem;
        font-size: 0.9rem;
    }

    /* Footer Quote */
    .footer-quote {
        text-align: center;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .footer-quote p {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.85rem;
        font-style: italic;
        font-weight: 300;
        margin: 0;
        line-height: 1.4;
    }

    /* Form Groups */
    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group:last-of-type {
        margin-bottom: 2rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .login-title {
            font-size: 1.5rem;
        }
        
        .navbar-brand {
            font-size: 1.3rem;
        }
        
        .hogwarts-logo {
            width: 32px;
            height: 32px;
        }
        
        .card-header-elegant,
        .card-body-elegant {
            padding: 1.5rem;
        }
    }

    /* Loading state */
    .btn-elegant.loading {
        pointer-events: none;
        opacity: 0.7;
    }

    .btn-elegant.loading::after {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        margin: auto;
        border: 2px solid transparent;
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('images/hogwarts.png') }}" alt="Hogwarts" class="hogwarts-logo">
            <span>Hogwarts Academy</span>
        </a>
    </div>
</nav>

<!-- Login Form -->
<div class="container login-container">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="login-card">
                <div class="card-header-elegant">
                    <h2 class="login-title">Welcome Back</h2>
                    <p class="login-subtitle">Please sign in to your account</p>
                </div>
                
                <div class="card-body-elegant">
                    @if($errors->any())
                        <div class="alert alert-elegant">
                            <div class="alert-title">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                                    <path d="M12 9v4"/>
                                    <path d="m12 17 .01 0"/>
                                </svg>
                                Authentication Error
                            </div>
                            <ul>
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" id="loginForm">
                        @csrf
                        
                        <div class="form-group">
                            <label for="email" class="form-label-elegant">Email Address</label>
                            <input type="email" id="email" name="email"
                                   class="form-control-elegant" 
                                   value="{{ old('email') }}" 
                                   placeholder="Enter your email"
                                   required autofocus>
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label-elegant">Password</label>
                            <input type="password" id="password" name="password"
                                   class="form-control-elegant"
                                   placeholder="Enter your password"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-elegant" id="loginBtn">
                            Sign In
                        </button>
                        
                        <div class="footer-quote">
                            <p>"It is our choices that show what we truly are, far more than our abilities."</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('loginForm');
    const btn = document.getElementById('loginBtn');
    
    form.addEventListener('submit', function() {
        btn.classList.add('loading');
        btn.innerHTML = 'Signing In...';
    });
    
    // Add smooth focus effects
    const inputs = document.querySelectorAll('.form-control-elegant');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
        });
    });
});
</script>

@endsection