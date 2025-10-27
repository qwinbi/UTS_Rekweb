<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penginapan extends Model
{
    protected $fillable = [
        'nama',
        'deskripsi',
        'lokasi',
        'harga_per_malam',
        'fasilitas',
        'tipe',
        'gambar',
        'is_rekomendasi',
        'is_active'
    ];

    protected $casts = [
        'harga_per_malam' => 'decimal:2',
        'is_rekomendasi' => 'boolean',
        'is_active' => 'boolean',
    ];
}