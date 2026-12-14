@php
    $latar = $b->gambar
        ? "url('" . asset('storage/' . $b->gambar) . "') center/cover"
        : 'linear-gradient(135deg, #1d4ed8, #0ea5e9)';
@endphp
<div class="card card-gelap h-100">
    <div class="event-img" style="background: {{ $latar }}"></div>
    <div class="card-body d-flex flex-column">
        <div class="mb-2">
            <span class="badge text-bg-info">
                <i class="bi bi-calendar-event"></i> {{ $b->tanggal_event->translatedFormat('d F Y') }}
            </span>
            @if ($b->tanggal_event->lt(today()))
                <span class="badge text-bg-secondary">Selesai</span>
            @endif
        </div>
        <h5 class="fw-bold text-white">{{ $b->judul }}</h5>
        <p class="small text-secondary mb-1"><i class="bi bi-geo-alt"></i> {{ $b->tempat }}</p>
        @if ($b->deskripsi)
            <p class="small mb-3">{{ $b->deskripsi }}</p>
        @endif
        <a href="{{ route('public.merchandise', ['event' => $b->judul]) }}"
           class="btn btn-sm btn-outline-info mt-auto align-self-start">Lihat Merchandise</a>
    </div>
</div>