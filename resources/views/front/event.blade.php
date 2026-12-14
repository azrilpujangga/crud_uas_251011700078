@extends('layouts.front')

@section('title', 'Event | Merchandise Event')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold judul-seksi text-white mb-1">Event</h2>
    <p class="text-secondary mb-4">Daftar konser dan event yang akan hadir.</p>

    <h5 class="fw-bold text-info mb-3">Akan Datang</h5>
    <div class="row g-4 mb-5">
        @forelse ($mendatang as $b)
            <div class="col-12 col-md-6 col-lg-4">
                @include('front._event', ['b' => $b])
            </div>
        @empty
            <div class="col-12 text-secondary">Belum ada event mendatang.</div>
        @endforelse
    </div>

    @if ($selesai->isNotEmpty())
        <h5 class="fw-bold text-secondary mb-3">Sudah Berlalu</h5>
        <div class="row g-4">
            @foreach ($selesai as $b)
                <div class="col-12 col-md-6 col-lg-4">
                    @include('front._event', ['b' => $b])
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection