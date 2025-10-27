<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketPerjalanan extends Model
{
    use HasFactory;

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
        'is_popular',
        'is_active'
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'is_popular' => 'boolean',
        'is_active' => 'boolean'
    ];
}