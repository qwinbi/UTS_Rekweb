<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->is_admin === true;
    }

    /**
     * Check if user is regular user (not admin)
     */
    public function isUser(): bool
    {
        return !$this->isAdmin();
    }

    /**
     * Get the penginapans created by this user
     */
    public function penginapans()
    {
        return $this->hasMany(Penginapan::class);
    }

    /**
     * Get the wisatas created by this user
     */
    public function wisatas()
    {
        return $this->hasMany(Wisata::class);
    }

    /**
     * Get the paket perjalanans created by this user
     */
    public function paketPerjalanans()
    {
        return $this->hasMany(PaketPerjalanan::class);
    }

    /**
     * Scope a query to only include admin users.
     */
    public function scopeAdmins($query)
    {
        return $query->where('is_admin', true);
    }

    /**
     * Scope a query to only include regular users.
     */
    public function scopeRegularUsers($query)
    {
        return $query->where('is_admin', false);
    }

    /**
     * Get the user's role name.
     */
    public function getRoleNameAttribute(): string
    {
        return $this->isAdmin() ? 'Admin' : 'User';
    }

    /**
     * Make user an admin.
     */
    public function makeAdmin(): void
    {
        $this->update(['is_admin' => true]);
    }

    /**
     * Make user a regular user.
     */
    public function makeRegularUser(): void
    {
        $this->update(['is_admin' => false]);
    }
}