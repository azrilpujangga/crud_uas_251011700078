<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    private function rules(): array
    {
        return [
            'judul'         => ['required', 'string', 'max:255'],
            'tanggal_event' => ['required', 'date'],
            'tempat'        => ['required', 'string', 'max:255'],
            'deskripsi'     => ['nullable', 'string', 'max:500'],
            'gambar'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    private function messages(): array
    {
        return [
            'judul.required'         => 'Judul konser wajib diisi.',
            'tanggal_event.required' => 'Tanggal konser wajib diisi.',
            'tanggal_event.date'     => 'Format tanggal tidak valid.',
            'tempat.required'        => 'Tempat konser wajib diisi.',
            'deskripsi.max'          => 'Deskripsi maksimal 500 karakter.',
            'gambar.image'           => 'File harus berupa gambar.',
            'gambar.mimes'           => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'             => 'Ukuran gambar maksimal 4 MB.',
        ];
    }

    public function index()
    {
        $banners = Banner::orderBy('tanggal_event')->get();
        return view('banner.index', compact('banners'));
    }

    public function create()
    {
        return view('banner.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['aktif'] = $request->boolean('aktif');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('banner', 'public');
        }

        Banner::create($data);

        return redirect()->route('banner.index')
            ->with('success', 'Banner berhasil ditambahkan.');
    }

    public function edit(Banner $banner)
    {
        return view('banner.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['aktif'] = $request->boolean('aktif');

        if ($request->hasFile('gambar')) {
            if ($banner->gambar) {
                Storage::disk('public')->delete($banner->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('banner', 'public');
        } else {
            unset($data['gambar']);
        }

        $banner->update($data);

        return redirect()->route('banner.index')
            ->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroy(Banner $banner)
    {
        if ($banner->gambar) {
            Storage::disk('public')->delete($banner->gambar);
        }

        $banner->delete();

        return redirect()->route('banner.index')
            ->with('success', 'Banner berhasil dihapus.');
    }
}