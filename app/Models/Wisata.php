<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Wisata extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_wisata',
        'slug',
        'lokasi',
        'deskripsi',
        'harga_tiket',
        'jam_operasional',
        'kategori',
        'fasilitas',
        'gambar',
        'rating',
        'is_rekomendasi',
        'is_active',
        'user_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'harga_tiket' => 'decimal:2',
        'rating' => 'decimal:1',
        'is_rekomendasi' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Boot function for automatic slug generation
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($wisata) {
            if (empty($wisata->slug)) {
                $wisata->slug = Str::slug($wisata->nama_wisata);
            }
        });

        static::updating(function ($wisata) {
            if ($wisata->isDirty('nama_wisata')) {
                $wisata->slug = Str::slug($wisata->nama_wisata);
            }
        });
    }

    /**
     * Get the user that created the wisata
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Scope a query to only include active wisatas.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include recommended wisatas.
     */
    public function scopeRecommended($query)
    {
        return $query->where('is_rekomendasi', true);
    }

    /**
     * Scope a query to filter by kategori.
     */
    public function scopeByKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }

    /**
     * Get formatted harga tiket
     */
    public function getHargaTiketFormattedAttribute()
    {
        return 'Rp ' . number_format($this->harga_tiket, 0, ',', '.');
    }

    /**
     * Get short description
     */
    public function getDeskripsiSingkatAttribute()
    {
        return Str::limit($this->deskripsi, 150);
    }

    /**
     * Get fasilitas as array
     */
    public function getFasilitasArrayAttribute()
    {
        return explode(',', $this->fasilitas);
    }

    /**
     * Check if wisata is recommended
     */
    public function isRecommended()
    {
        return $this->is_rekomendasi;
    }

    /**
     * Check if wisata is active
     */
    public function isActive()
    {
        return $this->is_active;
    }
}