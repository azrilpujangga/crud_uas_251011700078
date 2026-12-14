@extends('layouts.admin')

@section('title', 'Data Merchandise')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h5 class="fw-bold mb-0">Data Merchandise Event</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('merchandise.pdf') }}" class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf"></i> Export PDF
        </a>
        <a href="{{ route('merchandise.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Data
        </a>
    </div>
</div>

        <div class="table-responsive">
            <table id="tabel-merchandise" class="table table-striped table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>ID Barang</th>
                        <th>Gambar</th>
                        <th>Nama Barang</th>
                        <th>Event Terkait</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($merchandises as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->id_barang }}</td>
                        <td>
                            @if ($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_barang }}"
                                     width="60" height="60" class="rounded object-fit-cover">
                            @else
                                <span class="text-muted small">Tidak ada</span>
                            @endif
                        </td>
                        <td>{{ $item->nama_barang }}</td>
                        <td>{{ $item->event_terkait }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>{{ $item->stok }}</td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('merchandise.show', $item) }}" class="btn btn-sm btn-info text-white">Detail</a>
                            <a href="{{ route('merchandise.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('merchandise.destroy', $item) }}" method="POST" class="d-inline form-hapus">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#tabel-merchandise').DataTable({
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                zeroRecords: 'Data tidak ditemukan',
                paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
            },
            columnDefs: [{ orderable: false, targets: [2, 7] }]
        });

        $('.form-hapus').on('submit', function (e) {
            if (!confirm('Yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });
</script>
@endpush