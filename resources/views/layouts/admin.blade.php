<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Merchandise Event</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f6fb; }
        .sidebar {
            --bs-offcanvas-width: 260px;
            --bs-offcanvas-bg: #1e1b4b;
            width: 260px;
            min-height: 100vh;
            background-color: #1e1b4b !important;
            color: #fff;
            flex-shrink: 0;
        }
        .sidebar .brand { font-weight: 700; font-size: 1.1rem; }
        .sidebar .menu-label {
            font-size: .7rem; letter-spacing: .08em; text-transform: uppercase;
            color: #a5b4fc; margin: 1.25rem 0 .5rem;
        }
        .sidebar .nav-link {
            color: #c7d2fe; border-radius: .6rem; padding: .6rem .9rem;
            display: flex; align-items: center; gap: .65rem;
        }
        .sidebar .nav-link:hover { background: rgba(255, 255, 255, .08); color: #fff; }
        .sidebar .nav-link.active { background: #4f46e5; color: #fff; }
        .topbar { background: #fff; }
        .card { border: 0; border-radius: .9rem; }
        .stat-icon {
            width: 52px; height: 52px; border-radius: .9rem;
            display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
        }
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar">
        <div class="p-3 d-flex flex-column h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="brand"><i class="bi bi-bag-heart me-2"></i>Merchandise Event</span>
                <button type="button" class="btn-close btn-close-white d-lg-none"
                        data-bs-dismiss="offcanvas" data-bs-target="#sidebar"></button>
            </div>

            <div class="menu-label">Menu</div>
            <nav class="nav flex-column gap-1">
                <a href="{{ route('dashboard') }}"
                   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('merchandise.index') }}"
                   class="nav-link {{ request()->routeIs('merchandise.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> Data Merchandise
                </a>
                <a href="{{ route('banner.index') }}"
                   class="nav-link {{ request()->routeIs('banner.*') ? 'active' : '' }}">
                    <i class="bi bi-images"></i> Banner Konser
                </a>
            </nav>

            <div class="menu-label">Lainnya</div>
            <nav class="nav flex-column gap-1">
                <a href="{{ url('/') }}" target="_blank" class="nav-link">
                    <i class="bi bi-globe"></i> Lihat Website
                </a>
            </nav>

            <div class="mt-auto pt-3 border-top border-secondary-subtle">
                <div class="small mb-2"><i class="bi bi-person-circle me-1"></i> {{ auth()->user()->username }}</div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-outline-light w-100">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="flex-grow-1" style="min-width: 0;">
        <header class="topbar shadow-sm px-3 py-2 d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary d-lg-none" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#sidebar">
                <i class="bi bi-list"></i>
            </button>
            <h6 class="mb-0 fw-semibold">@yield('title')</h6>
        </header>

        <main class="p-3 p-lg-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="text-center text-muted small pb-4">
            &copy; {{ date('Y') }} Rekayasa Web | Sistem Informasi UNPAM
        </footer>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>