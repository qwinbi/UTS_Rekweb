<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketPerjalanan extends Model
{
    // HAPUS BARIS INI: use SoftDeletes;
    
    protected $table = 'paket_perjalanans';
    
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
        'is_active',
        'is_popular'
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'is_active' => 'boolean',
        'is_popular' => 'boolean',
    ];

    // HAPUS METHOD INI JIKA ADA:
    // public static function boot()
    // {
    //     parent::boot();
    //     static::addGlobalScope('notDeleted', function ($builder) {
    //         $builder->whereNull('deleted_at');
    //     });
    // }
}