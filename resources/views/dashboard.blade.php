@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-box-seam"></i></div>
                <div>
                    <div class="text-muted small">Jenis Barang</div>
                    <div class="fs-4 fw-bold">{{ $totalBarang }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-stack"></i></div>
                <div>
                    <div class="text-muted small">Total Stok</div>
                    <div class="fs-4 fw-bold">{{ number_format($totalStok, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-calendar-event"></i></div>
                <div>
                    <div class="text-muted small">Event Terkait</div>
                    <div class="fs-4 fw-bold">{{ $totalEvent }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-info-subtle text-info"><i class="bi bi-images"></i></div>
                <div>
                    <div class="text-muted small">Banner Aktif</div>
                    <div class="fs-4 fw-bold">{{ $totalBanner }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Merchandise Terbaru</h6>
                    <a href="{{ route('merchandise.index') }}" class="small">Lihat semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Nama Barang</th><th>Event</th><th>Harga</th><th>Stok</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($terbaru as $item)
                            <tr>
                                <td>{{ $item->nama_barang }}</td>
                                <td>{{ $item->event_terkait }}</td>
                                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td>{{ $item->stok }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Stok Menipis (5 atau kurang)</h6>
                @forelse ($stokMenipis as $item)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span>{{ $item->nama_barang }}</span>
                        <span class="badge {{ $item->stok == 0 ? 'text-bg-danger' : 'text-bg-warning' }}">
                            {{ $item->stok == 0 ? 'Habis' : 'Sisa ' . $item->stok }}
                        </span>
                    </div>
                @empty
                    <p class="text-muted mb-0">Semua stok aman.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection