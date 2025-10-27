<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Penginapan extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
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
        'is_active',
        'user_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'harga_per_malam' => 'decimal:2',
        'rating' => 'decimal:1',
        'bintang' => 'integer',
        'is_rekomendasi' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Boot function for automatic slug generation
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($penginapan) {
            if (empty($penginapan->slug)) {
                $penginapan->slug = Str::slug($penginapan->nama_penginapan);
            }
        });

        static::updating(function ($penginapan) {
            if ($penginapan->isDirty('nama_penginapan')) {
                $penginapan->slug = Str::slug($penginapan->nama_penginapan);
            }
        });
    }

    /**
     * Get the user that created the penginapan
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
     * Scope a query to only include active penginapans.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include recommended penginapans.
     */
    public function scopeRecommended($query)
    {
        return $query->where('is_rekomendasi', true);
    }

    /**
     * Scope a query to filter by tipe.
     */
    public function scopeByTipe($query, $tipe)
    {
        return $query->where('tipe', $tipe);
    }

    /**
     * Scope a query to filter by bintang.
     */
    public function scopeByBintang($query, $bintang)
    {
        return $query->where('bintang', $bintang);
    }

    /**
     * Get formatted harga per malam
     */
    public function getHargaPerMalamFormattedAttribute()
    {
        return 'Rp ' . number_format($this->harga_per_malam, 0, ',', '.');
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
     * Get tipe formatted
     */
    public function getTipeFormattedAttribute()
    {
        return ucfirst(str_replace('_', ' ', $this->tipe));
    }

    /**
     * Get bintang stars
     */
    public function getBintangStarsAttribute()
    {
        return str_repeat('⭐', $this->bintang);
    }

    /**
     * Check if penginapan is recommended
     */
    public function isRecommended()
    {
        return $this->is_rekomendasi;
    }

    /**
     * Check if penginapan is active
     */
    public function isActive()
    {
        return $this->is_active;
    }
}