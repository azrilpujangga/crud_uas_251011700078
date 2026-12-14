@extends('layouts.front')

@section('title', 'Merchandise | Merchandise Event')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold judul-seksi text-white mb-1">Merchandise</h2>
    <p class="text-secondary mb-4">Semua merchandise resmi dari event kami.</p>

    <div class="row g-3 mb-4">
        <div class="col-md-8">
            <input type="text" id="cari" class="form-control form-control-lg" placeholder="Cari nama barang...">
        </div>
        <div class="col-md-4">
            <select id="filter-event" class="form-select form-select-lg">
                <option value="">Semua Event</option>
                @foreach ($events as $event)
                    <option value="{{ strtolower($event) }}"
                        @selected(strtolower(request('event', '')) === strtolower($event))>{{ $event }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="row g-4">
        @forelse ($merchandises as $item)
            <div class="col-12 col-sm-6 col-lg-3 produk-item"
                 data-nama="{{ strtolower($item->nama_barang) }}"
                 data-event="{{ strtolower($item->event_terkait) }}">
                @include('front._produk', ['item' => $item])
            </div>
        @empty
            <div class="col-12 text-center text-secondary py-5">Belum ada merchandise yang tersedia.</div>
        @endforelse
    </div>

    <div id="kosong" class="text-center text-secondary py-5 d-none">Merchandise tidak ditemukan.</div>
</div>
@endsection

@push('scripts')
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
            const cocok = el.dataset.nama.includes(kata) && (event === '' || el.dataset.event === event);
            el.classList.toggle('d-none', !cocok);
            if (cocok) tampil++;
        });

        kosong.classList.toggle('d-none', tampil > 0 || items.length === 0);
    }

    cari.addEventListener('input', saring);
    filterEvent.addEventListener('change', saring);
    saring();
</script>
@endpush