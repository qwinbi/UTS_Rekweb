<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penginapan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_penginapan',
        'alamat',
        'kontak',
        'harga_per_malam',
        'fasilitas',
        'foto'
    ];

    protected $casts = [
        'harga_per_malam' => 'decimal:2',
    ];
}