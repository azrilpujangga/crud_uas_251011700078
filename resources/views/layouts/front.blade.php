<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Merchandise Event')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background-color: #000;
            background: linear-gradient(160deg, #000000 0%, #060d24 40%, #0b2a5b 100%) fixed;
            color: #e5e7eb;
        }
        .navbar-front {
            background: rgba(0, 0, 0, .55);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }
        .navbar-front .nav-link {
            color: #cbd5e1; font-weight: 500; padding: .5rem 1rem; border-radius: .5rem;
        }
        .navbar-front .nav-link:hover { color: #fff; }
        .navbar-front .nav-link.active { color: #fff; background: rgba(56, 189, 248, .2); }

        .card-gelap {
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 1rem;
            overflow: hidden;
            transition: transform .2s, border-color .2s;
        }
        .card-gelap:hover { transform: translateY(-4px); border-color: #38bdf8; }

        .banner-slide {
            min-height: 380px;
            display: flex;
            align-items: center;
            color: #fff;
            padding: 4rem 3rem;
            text-shadow: 0 2px 8px rgba(0, 0, 0, .6);
        }
        .produk-img { height: 220px; width: 100%; object-fit: cover; }
        .produk-placeholder {
            height: 220px; display: flex; align-items: center; justify-content: center;
            background: rgba(255, 255, 255, .08); color: #64748b; font-size: 3rem;
        }
        .event-img { height: 180px; }
        .judul-seksi { border-left: 4px solid #38bdf8; padding-left: .75rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-front sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-info" href="{{ route('home') }}">
                <i class="bi bi-bag-heart me-1"></i> Merchandise Event
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav mx-auto gap-md-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                           href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.merchandise') ? 'active' : '' }}"
                           href="{{ route('public.merchandise') }}">Merchandise</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.event') ? 'active' : '' }}"
                           href="{{ route('public.event') }}">Event</a>
                    </li>
                </ul>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-info">Dashboard Admin</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-info">Login Admin</a>
                @endauth
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="text-center text-secondary small py-4 mt-4">
        &copy; {{ date('Y') }} Rekayasa Web | Sistem Informasi UNPAM
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>