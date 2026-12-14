@extends('layouts.front')

@section('title', 'Home | Merchandise Event')

@section('content')
@if ($banners->isEmpty())
    <section class="banner-slide text-center" style="background: linear-gradient(135deg, #1d4ed8, #0ea5e9)">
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
                : 'linear-gradient(135deg, #1d4ed8, #0ea5e9)';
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
                    <a href="{{ route('public.merchandise', ['event' => $b->judul]) }}"
                       class="btn btn-light fw-semibold">Lihat Merchandise</a>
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

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold judul-seksi mb-0 text-white">Merchandise Terbaru</h4>
        <a href="{{ route('public.merchandise') }}" class="btn btn-sm btn-outline-info">Lihat Semua</a>
    </div>
    <div class="row g-4 mb-5">
        @forelse ($merchandises as $item)
            <div class="col-12 col-sm-6 col-lg-3">
                @include('front._produk', ['item' => $item])
            </div>
        @empty
            <div class="col-12 text-center text-secondary py-4">Belum ada merchandise.</div>
        @endforelse
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold judul-seksi mb-0 text-white">Event Mendatang</h4>
        <a href="{{ route('public.event') }}" class="btn btn-sm btn-outline-info">Lihat Semua</a>
    </div>
    <div class="row g-4">
        @forelse ($events as $b)
            <div class="col-12 col-md-6 col-lg-4">
                @include('front._event', ['b' => $b])
            </div>
        @empty
            <div class="col-12 text-center text-secondary py-4">Belum ada event mendatang.</div>
        @endforelse
    </div>
</div>
@endsection