<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketPerjalanan extends Model
{
    protected $fillable = [
        'nama_paket',
        'slug',
        'harga',
        'durasi',
        'min_orang',
        'max_orang',
        'fasilitas',
        'deskripsi',
        'itinerary',
        'syarat_ketentuan',
        'gambar',
        'is_active',
        'is_popular'
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'is_active' => 'boolean',
        'is_popular' => 'boolean',
    ];
}