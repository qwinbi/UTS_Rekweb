<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_tempat',
        'lokasi',
        'deskripsi',
        'kategori',
        'foto'
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];
}