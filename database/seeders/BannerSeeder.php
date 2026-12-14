<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $data = [
            [
                'id' => 1,
                'judul' => 'The eternal sunshine tour',
                'tanggal_event' => '2027-01-07',
                'tempat' => 'Gelora Bung Karno Stadium',
                'deskripsi' => 'Ticket Available at ticket.com',
                'gambar' => 'banner/yAmuDgUOOP7jyM1ArltlT00vkkNMG9RX8tyKjNXS.webp',
            ],
            [
                'id' => 2,
                'judul' => 'Justice World Tour',
                'tanggal_event' => '2026-12-31',
                'tempat' => 'Jakarta International Stadium',
                'deskripsi' => 'Ticket Available at ticket.com',
                'gambar' => 'banner/sMp3EBMdOG1qmkwpngciZqoHAGFQnOfPJhQdhL6R.jpg',
            ],
            [
                'id' => 3,
                'judul' => 'After Hours Till Dawn Tour',
                'tanggal_event' => '2027-02-14',
                'tempat' => 'Istora Senayan',
                'deskripsi' => 'Ticket Available at ticket.com',
                'gambar' => 'banner/ZSoTV8idQ85aWu3ohq2LTF7wrzc5YAnjB7XqHH3h.jpg',
            ],
            [
                'id' => 4,
                'judul' => 'Whatever\'s Clever World Tour',
                'tanggal_event' => '2027-03-20',
                'tempat' => 'Jakarta International Stadium',
                'deskripsi' => 'Ticket Available at ticket.com',
                'gambar' => 'banner/tWcueEm8hcmVJWbW0O3m2AbdKnpyrPrX7Ov7QIJq.jpg',
            ],
        ];

        foreach ($data as $row) {
            DB::table('banners')->insert($row + [
                'aktif' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
