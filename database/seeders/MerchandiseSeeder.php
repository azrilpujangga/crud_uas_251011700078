<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MerchandiseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Format: [id_barang, gambar, nama_barang, event_terkait, harga, stok]
        $data = [
            [3,  'merchandise/gpnUs5AvdgnsSu5skas2K4PSZPEvlybYifKfe9Zn.jpg', 'Tour Hoodie (The Eternal Sunshine Tour)', 'The eternal sunshine tour', 350000, 25],
            [4,  'merchandise/nRV2dV2t2YA7qaLYtvpu8c2AM0AOwNVFuasjvQg9.jpg', 'Oversized Tote Bag (Eternal Sunshine Tour Dates)', 'The eternal sunshine tour', 300000, 50],
            [5,  'merchandise/WCYIXlvEWP5JrfjQmpd9oqL2T8e46kGgoTOlBxKo.jpg', 'Graphic Tour T-Shirt (Depan & Belakang)', 'The eternal sunshine tour', 250000, 25],
            [6,  'merchandise/1t1NpfWECYkriRKBHsM1swsmfgBryB2hqDu61AoW.jpg', 'Long-Sleeve Tour Tee (Dangerous Woman Edition)', 'The eternal sunshine tour', 280000, 25],
            [7,  'merchandise/Gc4dKzUJCDYICN27HHGVYWeN5RyZuBmLwZ2yCaAj.jpg', 'The Weeknd Charcoal Hoodie', 'After Hours Till Dawn Tour', 500000, 15],
            [8,  'merchandise/VgIPZvx4sUj8EMQmEGZKTOBZKHiOYhffGwzHxHRg.jpg', 'After Hours Til Dawn Stadium Tour T-Shirt', 'After Hours Till Dawn Tour', 450000, 10],
            [9,  'merchandise/uzALb8Z1SvNM4leegeVgK23D9liNZ3S8bMxYW4bp.jpg', 'XO Crimson Tote Bag', 'After Hours Till Dawn Tour', 400000, 10],
            [10, 'merchandise/tfCwsQcUiSbCsrhFAbkV48v79LEPCqBOPvNtEeKZ.jpg', 'XO Washed Dad Cap', 'After Hours Till Dawn Tour', 500000, 5],
            [11, 'merchandise/oiOzOZDtjcznJtcDCvl6aw6YV4W59zYyjFFY5slb.jpg', 'Justice World Tour Cream Hoodie', 'Justice World Tour', 650000, 10],
            [12, 'merchandise/30h1ZUjFXiSwY44WsTYzmKULQLoZishKWTBkodeD.jpg', 'Justice World Tour Portrait T-Shirt', 'Justice World Tour', 500000, 10],
            [13, 'merchandise/6OSkaJaTFrlK9gCrMYcamZdlPWs4qgfYMYG8jGK1.jpg', 'Justice World Tour Canvas Tote Bag', 'Justice World Tour', 400000, 10],
            [14, 'merchandise/7YBXKZWRPI6A3w7kswwlGEGOuOkQROzNGz5NFtDH.jpg', 'Justice Neon Green Knit Beanie', 'Justice World Tour', 450000, 10],
            [15, 'merchandise/eXT4r3CaBdT1gI7df9NLdMrrnEsDH2OWGWGL7nFW.jpg', 'Charlie "The Live Experience" Navy Hoodie', 'Whatever\'s Clever World Tour', 400000, 45],
            [16, 'merchandise/Jo6331VkNWyiljVnO6GkZirZnyqdNgWDkaPvO5QX.jpg', 'Charlie Puth Vintage Concert T-Shirt', 'Whatever\'s Clever World Tour', 350000, 15],
            [17, 'merchandise/M6dYOyP3m2fW8iQ0AS7LFIrMxSeeGl0qRB2pm8LZ.jpg', 'Charlie Puth "Cassette & Keys" Canvas Tote Bag', 'Whatever\'s Clever World Tour', 250000, 15],
            [18, 'merchandise/DxchdczUcoIj9Pn9kJKfDX2FwYg6YmX63R83iYeR.jpg', 'Charlie Retro Cursive Burgundy Dad Cap', 'Whatever\'s Clever World Tour', 300000, 5],
        ];

        foreach ($data as [$id, $gambar, $nama, $event, $harga, $stok]) {
            DB::table('merchandises')->insert([
                'id_barang'     => $id,
                'gambar'        => $gambar,
                'nama_barang'   => $nama,
                'event_terkait' => $event,
                'harga'         => $harga,
                'stok'          => $stok,
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
        }
    }
}
