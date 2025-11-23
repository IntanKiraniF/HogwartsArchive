<!-- resources/views/layouts/admin.blade.php -->

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin - {{ config('app.name', 'Website Galeri Sekolah') }} @yield('title')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        /* Admin Theme - Midnight Blue, Gray, Gold, Cream */
        :root {
            --hogwarts-primary: #0b1020;   /* midnight blue */
            --hogwarts-secondary: #151b2e; /* dark navy/gray */
            --hogwarts-gold: #f5d547;      /* warm gold */
            --hogwarts-dark: #050712;      /* almost black */
            --hogwarts-light: #fdf5e6;     /* cream text */
            --sidebar-width: 260px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Crimson Text', serif;
            background: radial-gradient(circle at top, #151b2e 0%, #050712 55%, #050712 100%);
            color: var(--hogwarts-light);
        }

        /* Top Navigation */
        .main-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            height: 70px;
            background: linear-gradient(135deg, var(--hogwarts-primary) 0%, var(--hogwarts-secondary) 100%);
            border-bottom: 3px solid var(--hogwarts-gold);
            box-shadow: 0 4px 15px rgba(212,175,55,0.3);
        }

        .navbar-hogwarts {
            height: 100%;
            padding: 0 20px;
        }

        .navbar-brand-hogwarts {
            display: flex;
            align-items: center;
            color: var(--hogwarts-gold) !important;
            text-decoration: none;
            font-family: 'Cinzel', serif;
            font-weight: 700;
            font-size: 1.5rem;
            margin-left: var(--sidebar-width);
            transition: margin-left 0.3s ease;
        }

        .navbar-brand-hogwarts img {
            width: 40px;
            height: 40px;
            margin-right: 10px;
            filter: drop-shadow(0 0 8px rgba(212,175,55,0.5));
        }

        .sidebar-toggle {
            background: none;
            border: none;
            color: var(--hogwarts-gold);
            font-size: 1.2rem;
            margin-right: 15px;
            cursor: pointer;
            padding: 8px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .sidebar-toggle:hover {
            background: rgba(212,175,55,0.1);
        }

        .navbar-nav-hogwarts {
            display: flex;
            align-items: center;
            margin-left: auto;
        }

        .nav-item-hogwarts {
            margin-left: 15px;
        }

        .nav-link-hogwarts {
            color: var(--hogwarts-light) !important;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            border: 1px solid transparent;
        }

        .nav-link-hogwarts:hover {
            background: rgba(11, 16, 32, 0.9);
            color: var(--hogwarts-gold) !important;
            border-color: var(--hogwarts-gold);
        }

        .nav-link-hogwarts i {
            margin-right: 8px;
        }

        /* Sidebar */
        .main-sidebar {
            position: fixed;
            top: 70px;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--hogwarts-primary) 0%, var(--hogwarts-secondary) 45%, var(--hogwarts-dark) 100%);
            border-right: 2px solid rgba(245, 213, 71, 0.4);
            transform: translateX(0);
            transition: transform 0.3s ease;
            z-index: 1020;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--hogwarts-gold) transparent;
        }

        .main-sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .main-sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .main-sidebar::-webkit-scrollbar-thumb {
            background: var(--hogwarts-gold);
            border-radius: 3px;
        }

        .sidebar-collapsed .main-sidebar {
            transform: translateX(-100%);
        }

        .sidebar-collapsed .navbar-brand-hogwarts {
            margin-left: 0;
        }

        .sidebar-collapsed .content-wrapper {
            margin-left: 0;
        }

        /* User Panel */
        .user-panel {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(212,175,55,0.2);
            background: rgba(212,175,55,0.05);
        }

        .user-panel .info {
            color: var(--hogwarts-gold);
            font-family: 'Cinzel', serif;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .user-panel .role {
            color: #d3d3d3;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        /* Sidebar Menu */
        .nav-sidebar {
            padding: 20px 0;
        }

        .nav-header {
            padding: 15px 20px 10px;
            color: var(--hogwarts-gold);
            font-family: 'Cinzel', serif;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid rgba(212,175,55,0.1);
            margin-bottom: 10px;
        }

        .nav-item-sidebar {
            margin-bottom: 5px;
        }

        .nav-link-sidebar {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #f5f5dc;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            font-weight: 500;
            background: rgba(0, 0, 0, 0.35);
        }

        .nav-link-sidebar:hover,
        .nav-link-sidebar.active {
            color: var(--hogwarts-gold);
            background: rgba(212,175,55,0.1);
            border-left-color: var(--hogwarts-gold);
        }

        .nav-link-sidebar i {
            width: 20px;
            margin-right: 15px;
            text-align: center;
        }

        /* Content Wrapper */
        .content-wrapper {
            margin-left: var(--sidebar-width);
            margin-top: 70px;
            min-height: calc(100vh - 70px);
            padding: 0;
            transition: margin-left 0.3s ease;
            background: transparent;
        }

        /* Footer */
        .main-footer {
            margin-left: var(--sidebar-width);
            background: rgba(26,26,26,0.9);
            border-top: 2px solid rgba(212,175,55,0.3);
            padding: 20px;
            color: #d3d3d3;
            text-align: center;
            transition: margin-left 0.3s ease;
        }

        .sidebar-collapsed .main-footer {
            margin-left: 0;
        }

        /* Alert Styling */
        .alert-hogwarts {
            border: none;
            border-radius: 10px;
            border-left: 4px solid var(--hogwarts-gold);
            background: rgba(212,175,55,0.1);
            color: var(--hogwarts-gold);
            padding: 15px 20px;
            margin: 20px;
        }

        .alert-success-hogwarts {
            border-left-color: #28a745;
            background: rgba(40,167,69,0.1);
            color: #28a745;
        }

        .alert-danger-hogwarts {
            border-left-color: #dc3545;
            background: rgba(220,53,69,0.1);
            color: #dc3545;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-sidebar {
                transform: translateX(-100%);
            }
            
            .navbar-brand-hogwarts {
                margin-left: 0;
            }
            
            .content-wrapper {
                margin-left: 0;
            }
            
            .main-footer {
                margin-left: 0;
            }
            
            .sidebar-open .main-sidebar {
                transform: translateX(0);
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(26,26,26,0.5);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--hogwarts-gold);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #b8941f;
        }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <!-- Main Header -->
        <nav class="main-header">
            <div class="navbar-hogwarts d-flex align-items-center">
                <button class="sidebar-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                
                <a href="{{ route('admin.dashboard') }}" class="navbar-brand-hogwarts">
                    <img src="{{ asset('images/harrypotter.png') }}" alt="Hogwarts Logo">
                    Hogwarts Admin
                </a>
                
                <div class="navbar-nav-hogwarts">
                    <div class="nav-item-hogwarts">
                        <a href="{{ url('/') }}" target="_blank" class="nav-link-hogwarts">
                            <i class="fas fa-external-link-alt"></i>
                            View Website
                        </a>
                    </div>
                    
                    <div class="nav-item-hogwarts dropdown">
                        <a href="#" class="nav-link-hogwarts dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fas fa-user-shield"></i>
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Sidebar -->
        <aside class="main-sidebar">
            <!-- User Panel -->
            <div class="user-panel">
                <div class="info">
                    <i class="fas fa-hat-wizard me-2"></i>{{ Auth::user()->name }}
                </div>
                <div class="role">
                    <i class="fas fa-crown me-1"></i>Administrator
                </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-sidebar flex-column">
                    <li class="nav-header">
                        <i class="fas fa-magic me-2"></i>MAIN NAVIGATION
                    </li>
                    
                    <li class="nav-item-sidebar">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link-sidebar {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-header">
                        <i class="fas fa-scroll me-2"></i>CONTENT MANAGEMENT
                    </li>

                    <li class="nav-item-sidebar">
                        <a href="{{ route('admin.categories.index') }}" class="nav-link-sidebar {{ Request::routeIs('admin.categories.*') ? 'active' : '' }}">
                            <i class="fas fa-tags"></i>
                            Categories
                        </a>
                    </li>

                    <li class="nav-item-sidebar">
                        <a href="{{ route('admin.post.index') }}" class="nav-link-sidebar {{ Request::routeIs('admin.post.*') ? 'active' : '' }}">
                            <i class="fas fa-newspaper"></i>
                            Posts
                        </a>
                    </li>

                    <li class="nav-item-sidebar">
                        <a href="{{ route('admin.galleries.index') }}" class="nav-link-sidebar {{ Request::routeIs('admin.galleries.*') ? 'active' : '' }}">
                            <i class="fas fa-images"></i>
                            Gallery
                        </a>
                    </li>

                    <li class="nav-item-sidebar">
                        <a href="{{ route('admin.galleries.like-analytics') }}" class="nav-link-sidebar {{ Request::routeIs('admin.galleries.like-analytics') ? 'active' : '' }}">
                            <i class="fas fa-heart"></i>
                            Likes
                        </a>
                    </li>

                    <li class="nav-item-sidebar">
                        <a href="{{ route('admin.galleries.comments') }}" class="nav-link-sidebar {{ Request::routeIs('admin.galleries.comments') ? 'active' : '' }}">
                            <i class="fas fa-comments"></i>
                            Comments
                        </a>
                    </li>

                    <li class="nav-item-sidebar">
                        <a href="{{ route('admin.jurusan.index') }}" class="nav-link-sidebar {{ Request::routeIs('admin.jurusan.*') ? 'active' : '' }}">
                            <i class="fas fa-graduation-cap"></i>
                            Jurusan
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="alert alert-success-hogwarts alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger-hogwarts alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger-hogwarts alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>

        <!-- Main Footer -->
        <footer class="main-footer">
            <div class="row">
                <div class="col-md-6">
                    <strong>&copy; {{ date('Y') }} <a href="#" style="color: var(--hogwarts-gold);">Hogwarts School Gallery</a>.</strong>
                    All rights reserved.
                </div>
                <div class="col-md-6 text-md-end">
                    <b>Version</b> 1.0.0 | <i class="fas fa-magic"></i> Made with Magic
                </div>
            </div>
        </footer>
    </div>

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <script>
        // Sidebar Toggle Function
        function toggleSidebar() {
            document.body.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebarCollapsed', document.body.classList.contains('sidebar-collapsed'));
        }

        // Mobile Sidebar Toggle
        function toggleMobileSidebar() {
            document.body.classList.toggle('sidebar-open');
        }

        // Load sidebar state from localStorage
        document.addEventListener('DOMContentLoaded', function() {
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (isCollapsed) {
                document.body.classList.add('sidebar-collapsed');
            }

            // Mobile sidebar handling
            if (window.innerWidth <= 768) {
                document.querySelector('.sidebar-toggle').onclick = toggleMobileSidebar;
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth <= 768) {
                document.body.classList.remove('sidebar-collapsed');
                document.querySelector('.sidebar-toggle').onclick = toggleMobileSidebar;
            } else {
                document.body.classList.remove('sidebar-open');
                document.querySelector('.sidebar-toggle').onclick = toggleSidebar;
            }
        });

        // Auto hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    if (alert.querySelector('.btn-close')) {
                        alert.querySelector('.btn-close').click();
                    }
                }, 5000);
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>