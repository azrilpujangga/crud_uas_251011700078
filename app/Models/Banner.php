<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'judul',
        'tanggal_event',
        'tempat',
        'deskripsi',
        'gambar',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_event' => 'date',
            'aktif' => 'boolean',
        ];
    }
}