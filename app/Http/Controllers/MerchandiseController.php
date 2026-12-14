<?php

namespace App\Http\Controllers;

use App\Models\Merchandise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class MerchandiseController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_barang'   => ['required', 'string', 'max:255'],
            'event_terkait' => ['required', 'string', 'max:255'],
            'harga'         => ['required', 'integer', 'min:0'],
            'stok'          => ['required', 'integer', 'min:0'],
            'gambar'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama_barang.required'   => 'Nama barang wajib diisi.',
            'event_terkait.required' => 'Event terkait wajib diisi.',
            'harga.required'         => 'Harga wajib diisi.',
            'harga.integer'          => 'Harga harus berupa angka bulat.',
            'harga.min'              => 'Harga tidak boleh negatif.',
            'stok.required'          => 'Stok wajib diisi.',
            'stok.integer'           => 'Stok harus berupa angka bulat.',
            'stok.min'               => 'Stok tidak boleh negatif.',
            'gambar.image'           => 'File harus berupa gambar.',
            'gambar.mimes'           => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'             => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    public function index()
    {
        $merchandises = Merchandise::latest('id_barang')->get();
        return view('merchandise.index', compact('merchandises'));
    }

    public function create()
    {
        return view('merchandise.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('merchandise', 'public');
        }

        Merchandise::create($data);

        return redirect()->route('merchandise.index')
            ->with('success', 'Data merchandise berhasil ditambahkan.');
    }

    public function show(Merchandise $merchandise)
    {
        return view('merchandise.show', compact('merchandise'));
    }

    public function edit(Merchandise $merchandise)
    {
        return view('merchandise.edit', compact('merchandise'));
    }

    public function update(Request $request, Merchandise $merchandise)
    {
        $data = $request->validate($this->rules(), $this->messages());

        if ($request->hasFile('gambar')) {
            if ($merchandise->gambar) {
                Storage::disk('public')->delete($merchandise->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('merchandise', 'public');
        } else {
            unset($data['gambar']); // tidak upload baru, pertahankan gambar lama
        }

        $merchandise->update($data);

        return redirect()->route('merchandise.index')
            ->with('success', 'Data merchandise berhasil diperbarui.');
    }

    public function destroy(Merchandise $merchandise)
    {
        if ($merchandise->gambar) {
            Storage::disk('public')->delete($merchandise->gambar);
        }

        $merchandise->delete();

        return redirect()->route('merchandise.index')
            ->with('success', 'Data merchandise berhasil dihapus.');
    }
    public function exportPdf()
{
    $merchandises = Merchandise::orderBy('id_barang')->get();

    $pdf = Pdf::loadView('merchandise.pdf', compact('merchandises'))
        ->setPaper('a4', 'landscape');

    return $pdf->download('laporan-merchandise-event.pdf');
}
}