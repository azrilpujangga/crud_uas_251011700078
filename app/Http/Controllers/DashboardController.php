<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Merchandise;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang  = Merchandise::count();
        $totalStok    = Merchandise::sum('stok');
        $totalEvent   = Merchandise::distinct('event_terkait')->count('event_terkait');
        $totalBanner  = Banner::where('aktif', true)->count();

        $terbaru      = Merchandise::latest('id_barang')->take(5)->get();
        $stokMenipis  = Merchandise::where('stok', '<=', 5)->orderBy('stok')->take(5)->get();

        return view('dashboard', compact(
            'totalBarang', 'totalStok', 'totalEvent', 'totalBanner', 'terbaru', 'stokMenipis'
        ));
    }
}