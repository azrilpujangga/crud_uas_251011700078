<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Merchandise;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::where('aktif', true)->orderBy('tanggal_event')->get();
        $merchandises = Merchandise::latest('id_barang')->take(4)->get();
        $events = $banners->filter(fn ($b) => $b->tanggal_event->gte(today()))->take(3);

        return view('front.home', compact('banners', 'merchandises', 'events'));
    }

    public function merchandise()
    {
        $merchandises = Merchandise::latest('id_barang')->get();
        $events = $merchandises->pluck('event_terkait')->unique()->sort()->values();

        return view('front.merchandise', compact('merchandises', 'events'));
    }

    public function event()
    {
        $banners = Banner::where('aktif', true)->orderBy('tanggal_event')->get();
        $mendatang = $banners->filter(fn ($b) => $b->tanggal_event->gte(today()));
        $selesai = $banners->filter(fn ($b) => $b->tanggal_event->lt(today()))->reverse();

        return view('front.event', compact('mendatang', 'selesai'));
    }
}