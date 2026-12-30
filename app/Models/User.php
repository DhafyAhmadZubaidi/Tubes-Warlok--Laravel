<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'status_verifikasi',
        'alamat',
        'no_identitas',
        'foto_profil',
        'catatan_verifikasi',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function store(): HasOne
    {
        return $this->hasOne(Store::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMerchant(): bool
    {
        return $this->role === 'merchant';
    }

    public function isKonsumen(): bool
    {
        return $this->role === 'konsumen';
    }

    public function isApproved(): bool
    {
        return $this->status_verifikasi === 'approved';
    }

    public function avatarUrl(): ?string
    {
        if (! $this->foto_profil) {
            return null;
        }

        $value = trim($this->foto_profil);

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return filter_var($value, FILTER_VALIDATE_URL) !== false ? $value : null;
        }

        if (str_starts_with($value, 'uploads/') && ! str_contains($value, '..') && preg_match('/^uploads\/[a-zA-Z0-9._\/-]+$/', $value)) {
            return asset($value);
        }

        return null;
    }
}
