<div class="mb-3">
    <label class="form-label">Judul Konser</label>
    <input type="text" name="judul" value="{{ old('judul', $banner->judul ?? '') }}"
        class="form-control @error('judul') is-invalid @enderror">
    @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Konser</label>
        <input type="date" name="tanggal_event"
            value="{{ old('tanggal_event', isset($banner) ? $banner->tanggal_event->format('Y-m-d') : '') }}"
            class="form-control @error('tanggal_event') is-invalid @enderror">
        @error('tanggal_event')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Tempat</label>
        <input type="text" name="tempat" value="{{ old('tempat', $banner->tempat ?? '') }}"
            class="form-control @error('tempat') is-invalid @enderror">
        @error('tempat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi Singkat</label>
    <textarea name="deskripsi" rows="3"
        class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $banner->deskripsi ?? '') }}</textarea>
    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Gambar Banner (poster konser)</label>
    @if (!empty($banner->gambar))
        <div class="mb-2">
            <img src="{{ asset('storage/' . $banner->gambar) }}" alt="Gambar saat ini" width="200" class="rounded border">
            <div class="form-text">Biarkan kosong jika tidak ingin mengganti gambar.</div>
        </div>
    @endif
    <input type="file" name="gambar" accept="image/*"
        class="form-control @error('gambar') is-invalid @enderror">
    <div class="form-text">Disarankan gambar lebar (landscape), misalnya 1600 x 600 piksel. Kalau kosong, banner memakai warna gradasi.</div>
    @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="form-check form-switch mb-4">
    <input type="hidden" name="aktif" value="0">
    <input class="form-check-input" type="checkbox" role="switch" name="aktif" value="1" id="aktif"
        @checked(old('aktif', $banner->aktif ?? true))>
    <label class="form-check-label" for="aktif">Tampilkan di halaman depan</label>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('banner.index') }}" class="btn btn-secondary">Batal</a>
</div>