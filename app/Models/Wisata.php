<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    protected $fillable = [
        'nama',
        'deskripsi', 
        'lokasi',
        'harga_tiket',
        'gambar',
        'is_active'
    ];

    protected $casts = [
        'harga_tiket' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}