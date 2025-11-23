<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Website Galeri Sekolah') }} - @yield('title')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        .navbar-brand { font-weight: bold; }

        /* Global guest footer (used by magical pages) */
        .hp-footer {
            background: rgba(0, 0, 0, 0.96);
            padding: 40px 0 20px;
            border-top: 1px solid rgba(245, 213, 71, 0.3);
            color: #fdf5e6;
            margin-top: 60px;
            font-family: 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        .hp-footer h5 {
            font-weight: 600;
            margin-bottom: 0.75rem;
            font-size: 1rem;
        }

        .hp-footer a {
            color: #f5d547;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .hp-footer a:hover {
            text-decoration: underline;
        }

        .hp-footer .footer-bottom {
            border-top: 1px solid rgba(245, 213, 71, 0.25);
            margin-top: 1.5rem;
            padding-top: 1rem;
            font-size: 0.85rem;
        }

        .hp-footer .footer-map {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.6);
            border: 1px solid rgba(245, 213, 71, 0.25);
            min-height: 220px;
        }

        .hp-footer .footer-map iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }
    </style>
    @stack('styles')
</head>
<body>

   
    <!-- Main Content -->
    <main>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show m-3">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show m-3">
                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Shared Guest Footer -->
    <footer class="hp-footer mt-4">
        <div class="container">
            <div class="row gy-4 align-items-stretch mb-3">
                <div class="col-lg-4 text-center text-lg-start d-flex flex-column justify-content-center">
                    <h5>SMK Hogwarts School</h5>
                    <p class="mb-1">Jl. Hogwarts No. 123, Kota Magis, Indonesia</p>
                    <p class="mb-0">Telp. (021) 1234 5678 • Email: info@hogwarts-school.edu</p>
                </div>
                <div class="col-lg-4 text-center d-flex flex-column justify-content-center">
                    <h5>Informasi</h5>
                    <div class="d-flex flex-column align-items-center gap-1 mt-1">
                        <a href="{{ route('news.index') }}">News</a>
                        <a href="{{ route('jurusan.index') }}">Houses</a>
                        <a href="{{ route('gallery.index') }}">Gallery</a>
                        <a href="{{ route('about.index') }}">About Us</a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="footer-map">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.835434509374!2d-122.419415!3d37.774929!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sHogwarts%20School!5e0!3m2!1sen!2sus!4v1600000000000"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>
            </div>
            <div class="footer-bottom text-center mt-3">
                &copy; {{ date('Y') }} SMK Hogwarts School. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    @stack('scripts')
</body>
</html>
