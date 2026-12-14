<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Merchandise Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fb; }
        .navbar-main { background: #fff; }
        .hero {
            background: linear-gradient(135deg, #4f46e5, #0ea5e9);
            color: #fff;
            padding: 4rem 0;
        }
        .produk-card {
            border: 0;
            border-radius: 1rem;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
        }
        .produk-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 .75rem 1.5rem rgba(0, 0, 0, .12) !important;
        }
        .produk-img {
            height: 220px;
            object-fit: cover;
            width: 100%;
            background: #e9ecef;
        }
        .produk-placeholder {
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e9ecef;
            color: #adb5bd;
            font-size: 3rem;
        }
        .banner-slide {
            min-height: 360px;
            display: flex;
            align-items: center;
            color: #fff;
            padding: 4rem 3rem;
}
    </style>
</head>
<body>
    <nav class="navbar navbar-expand navbar-main shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">
                <i class="bi bi-bag-heart me-1"></i> Merchandise Event
            </a>
            @auth
                <a href="{{ route('merchandise.index') }}" class="btn btn-sm btn-primary">Dashboard Admin</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary">Login Admin</a>
            @endauth
        </div>
    </nav>

  @if ($banners->isEmpty())
    <section class="banner-slide text-center" style="background: linear-gradient(135deg, #4f46e5, #0ea5e9)">
        <div class="container">
            <h1 class="fw-bold display-5">Merchandise Resmi Event</h1>
            <p class="lead mb-0">Temukan merchandise favoritmu dari berbagai event kami.</p>
        </div>
    </section>
@else
<section id="banner" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
    <div class="carousel-indicators">
        @foreach ($banners as $i => $b)
            <button type="button" data-bs-target="#banner" data-bs-slide-to="{{ $i }}"
                    class="{{ $loop->first ? 'active' : '' }}" aria-label="Slide {{ $i + 1 }}"></button>
        @endforeach
    </div>

    <div class="carousel-inner">
        @foreach ($banners as $b)
        @php
            $latar = $b->gambar
                ? "linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.55)), url('" . asset('storage/' . $b->gambar) . "') center/cover"
                : 'linear-gradient(135deg, #4f46e5, #0ea5e9)';
        @endphp
        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
            <div class="banner-slide" style="background: {{ $latar }}">
                <div class="container text-center">
                    <span class="badge text-bg-light mb-3">
                        <i class="bi bi-calendar-event"></i> {{ $b->tanggal_event->translatedFormat('d F Y') }}
                    </span>
                    <h1 class="fw-bold display-5">{{ $b->judul }}</h1>
                    <p class="lead mb-1"><i class="bi bi-geo-alt"></i> {{ $b->tempat }}</p>
                    @if ($b->deskripsi)
                        <p class="mb-4">{{ $b->deskripsi }}</p>
                    @endif
                    <a href="#daftar-produk" class="btn btn-light fw-semibold">Lihat Merchandise</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#banner" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#banner" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</section>
@endif
    <main class="container py-5">
        <div class="row g-3 mb-4">
            <div class="col-md-8">
                <input type="text" id="cari" class="form-control form-control-lg" placeholder="Cari nama barang...">
            </div>
            <div class="col-md-4">
                <select id="filter-event" class="form-select form-select-lg">
                    <option value="">Semua Event</option>
                    @foreach ($events as $event)
                        <option value="{{ strtolower($event) }}">{{ $event }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row g-4" id="daftar-produk">
            @forelse ($merchandises as $item)
            <div class="col-12 col-sm-6 col-lg-3 produk-item"
                 data-nama="{{ strtolower($item->nama_barang) }}"
                 data-event="{{ strtolower($item->event_terkait) }}">
                <div class="card produk-card shadow-sm h-100">
                    @if ($item->gambar)
                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_barang }}" class="produk-img">
                    @else
                        <div class="produk-placeholder"><i class="bi bi-image"></i></div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <span class="badge text-bg-primary align-self-start mb-2">{{ $item->event_terkait }}</span>
                        <h6 class="fw-bold">{{ $item->nama_barang }}</h6>
                        <div class="mt-auto">
                            <div class="fs-5 fw-bold text-primary">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                            @if ($item->stok > 0)
                                <span class="badge text-bg-success">Stok: {{ $item->stok }}</span>
                            @else
                                <span class="badge text-bg-danger">Stok habis</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-5">Belum ada merchandise yang tersedia.</div>
            @endforelse
        </div>

        <div id="kosong" class="text-center text-muted py-5 d-none">Merchandise tidak ditemukan.</div>
    </main>

    <footer class="text-center text-muted small pb-4">
        &copy; {{ date('Y') }} Rekayasa Web | Sistem Informasi UNPAM
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const cari = document.getElementById('cari');
        const filterEvent = document.getElementById('filter-event');
        const items = document.querySelectorAll('.produk-item');
        const kosong = document.getElementById('kosong');

        function saring() {
            const kata = cari.value.toLowerCase();
            const event = filterEvent.value;
            let tampil = 0;

            items.forEach(function (el) {
                const cocokNama = el.dataset.nama.includes(kata);
                const cocokEvent = event === '' || el.dataset.event === event;
                const tampilkan = cocokNama && cocokEvent;
                el.classList.toggle('d-none', !tampilkan);
                if (tampilkan) tampil++;
            });

            kosong.classList.toggle('d-none', tampil > 0 || items.length === 0);
        }

        cari.addEventListener('input', saring);
        filterEvent.addEventListener('change', saring);
    </script>
</body>
</html>