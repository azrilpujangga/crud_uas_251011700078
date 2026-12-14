<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Merchandise Event</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        .judul { text-align: center; margin-bottom: 14px; }
        .judul h2 { margin: 0; color: #4f46e5; }
        .judul p { margin: 2px 0 0; color: #666; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #4f46e5; color: #fff; padding: 7px; border: 1px solid #4f46e5; }
        td { padding: 6px; border: 1px solid #ccc; vertical-align: middle; }
        tr:nth-child(even) td { background: #f4f6fb; }
        .tengah { text-align: center; }
        .kanan { text-align: right; }
        .ringkas { margin-top: 12px; }
        .tanggal { margin-top: 20px; text-align: right; color: #666; }
    </style>
</head>
<body>
    <div class="judul">
        <h2>Laporan Data Merchandise Event</h2>
        <p>Rekayasa Web | Sistem Informasi Universitas Pamulang</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th width="55">ID Barang</th>
                <th width="70">Gambar</th>
                <th>Nama Barang</th>
                <th>Event Terkait</th>
                <th width="90">Harga</th>
                <th width="45">Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($merchandises as $item)
            <tr>
                <td class="tengah">{{ $loop->iteration }}</td>
                <td class="tengah">{{ $item->id_barang }}</td>
                <td class="tengah">
                    @if ($item->gambar && file_exists(public_path('storage/' . $item->gambar)))
                        <img src="{{ public_path('storage/' . $item->gambar) }}" width="55" height="55">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $item->nama_barang }}</td>
                <td>{{ $item->event_terkait }}</td>
                <td class="kanan">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                <td class="tengah">{{ $item->stok }}</td>
            </tr>
            @empty
            <tr><td colspan="7" class="tengah">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="ringkas">
        Total jenis barang: <strong>{{ $merchandises->count() }}</strong> |
        Total stok: <strong>{{ $merchandises->sum('stok') }}</strong>
    </div>

    <div class="tanggal">Dicetak pada: {{ now()->format('d-m-Y H:i') }}</div>
</body>
</html>