@extends('layouts.admin')

@section('title', 'Banner Konser')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h5 class="fw-bold mb-0">Banner Konser</h5>
            <a href="{{ route('banner.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Banner
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Tempat</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($banners as $b)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if ($b->gambar)
                                <img src="{{ asset('storage/' . $b->gambar) }}" width="100" class="rounded">
                            @else
                                <span class="text-muted small">Gradasi</span>
                            @endif
                        </td>
                        <td>{{ $b->judul }}</td>
                        <td>{{ $b->tanggal_event->format('d-m-Y') }}</td>
                        <td>{{ $b->tempat }}</td>
                        <td>
                            @if ($b->aktif)
                                <span class="badge text-bg-success">Tampil</span>
                            @else
                                <span class="badge text-bg-secondary">Disembunyikan</span>
                            @endif
                        </td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('banner.edit', $b) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('banner.destroy', $b) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus banner ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada banner.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection