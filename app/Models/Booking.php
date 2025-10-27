<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_booking',
        'user_id',
        'paket_perjalanan_id',
        'penginapan_id',
        'tanggal_berangkat',
        'tanggal_pulang',
        'jumlah_orang',
        'total_harga',
        'status',
        'catatan'
    ];

    protected $casts = [
        'tanggal_berangkat' => 'date',
        'tanggal_pulang' => 'date',
        'total_harga' => 'decimal:2'
    ];

    // Relationship with user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship with paket perjalanan
    public function paketPerjalanan()
    {
        return $this->belongsTo(PaketPerjalanan::class);
    }

    // Relationship with penginapan
    public function penginapan()
    {
        return $this->belongsTo(Penginapan::class);
    }

    // Generate booking code
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($booking) {
            if (empty($booking->kode_booking)) {
                $booking->kode_booking = 'BK-' . strtoupper(uniqid());
            }
        });
    }

    // Get formatted total price
    public function getFormattedTotalHargaAttribute()
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    // Get status badge
    public function getStatusBadgeAttribute()
    {
        $statuses = [
            'pending' => 'secondary',
            'confirmed' => 'primary',
            'paid' => 'success',
            'cancelled' => 'danger'
        ];

        $color = $statuses[$this->status] ?? 'secondary';
        return '<span class="badge bg-' . $color . '">' . ucfirst($this->status) . '</span>';
    }

    // Calculate duration
    public function getDurasiAttribute()
    {
        return $this->tanggal_berangkat->diffInDays($this->tanggal_pulang);
    }

    // Scope for status
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // Scope for user bookings
    public function scopeUserBookings($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}