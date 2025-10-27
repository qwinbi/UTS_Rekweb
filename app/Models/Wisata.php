<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_tempat',
        'slug',
        'lokasi',
        'deskripsi',
        'kategori',
        'foto',
        'rating',
        'jam_buka',
        'jam_tutup',
        'harga_tiket',
        'is_active'
    ];

    protected $casts = [
        'harga_tiket' => 'decimal:2',
        'rating' => 'decimal:1',
        'is_active' => 'boolean'
    ];

    // Sementara tanpa boot method untuk avoid error
    // protected static function boot() ...
}