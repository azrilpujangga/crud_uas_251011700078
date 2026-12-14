<div class="mb-3">
    <label class="form-label">Nama Barang</label>
    <input type="text" name="nama_barang"
        value="{{ old('nama_barang', $merchandise->nama_barang ?? '') }}"
        class="form-control @error('nama_barang') is-invalid @enderror">
    @error('nama_barang')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Event Terkait</label>
    <input type="text" name="event_terkait"
        value="{{ old('event_terkait', $merchandise->event_terkait ?? '') }}"
        class="form-control @error('event_terkait') is-invalid @enderror">
    @error('event_terkait')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" name="harga" min="0"
            value="{{ old('harga', $merchandise->harga ?? '') }}"
            class="form-control @error('harga') is-invalid @enderror">
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" min="0"
            value="{{ old('stok', $merchandise->stok ?? '') }}"
            class="form-control @error('stok') is-invalid @enderror">
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-4">
    <label class="form-label">Gambar</label>
    @if (!empty($merchandise->gambar))
        <div class="mb-2">
            <img src="{{ asset('storage/' . $merchandise->gambar) }}" alt="Gambar saat ini"
                 width="120" class="rounded border">
            <div class="form-text">Biarkan kosong jika tidak ingin mengganti gambar.</div>
        </div>
    @endif
    <input type="file" name="gambar" accept="image/*"
        class="form-control @error('gambar') is-invalid @enderror">
    @error('gambar')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('merchandise.index') }}" class="btn btn-secondary">Batal</a>
</div>