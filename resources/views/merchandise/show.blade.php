@extends('layouts.admin')

@section('title', 'Detail Merchandise')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="fw-bold mb-4">Detail Merchandise</h5>
        <div class="row">
            <div class="col-md-4 mb-3">
                @if ($merchandise->gambar)
                    <img src="{{ asset('storage/' . $merchandise->gambar) }}"
                         alt="{{ $merchandise->nama_barang }}" class="img-fluid rounded border">
                @else
                    <div class="border rounded p-5 text-center text-muted">Tidak ada gambar</div>
                @endif
            </div>
            <div class="col-md-8">
                <table class="table table-borderless">
                    <tr><th width="160">ID Barang</th><td>{{ $merchandise->id_barang }}</td></tr>
                    <tr><th>Nama Barang</th><td>{{ $merchandise->nama_barang }}</td></tr>
                    <tr><th>Event Terkait</th><td>{{ $merchandise->event_terkait }}</td></tr>
                    <tr><th>Harga</th><td>Rp {{ number_format($merchandise->harga, 0, ',', '.') }}</td></tr>
                    <tr><th>Stok</th><td>{{ $merchandise->stok }}</td></tr>
                </table>
                <a href="{{ route('merchandise.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection