<div class="card card-gelap h-100">
    @if ($item->gambar)
        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_barang }}" class="produk-img">
    @else
        <div class="produk-placeholder"><i class="bi bi-image"></i></div>
    @endif
    <div class="card-body d-flex flex-column">
        <span class="badge text-bg-info align-self-start mb-2">{{ $item->event_terkait }}</span>
        <h6 class="fw-bold text-white">{{ $item->nama_barang }}</h6>
        <div class="mt-auto">
            <div class="fs-5 fw-bold text-info">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
            @if ($item->stok > 0)
                <span class="badge text-bg-success">Stok: {{ $item->stok }}</span>
            @else
                <span class="badge text-bg-danger">Stok habis</span>
            @endif
        </div>
    </div>
</div>