<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penginapan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_penginapan',
        'slug',
        'alamat',
        'kontak',
        'email',
        'website',
        'harga_per_malam',
        'tipe',
        'bintang',
        'fasilitas',
        'deskripsi',
        'foto',
        'rating',
        'is_rekomendasi',
        'is_active'
    ];

    protected $casts = [
        'harga_per_malam' => 'decimal:2',
        'rating' => 'decimal:1',
        'is_rekomendasi' => 'boolean',
        'is_active' => 'boolean'
    ];
}