<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    protected $fillable = [
        'user_id',
        'nama_toko',
        'alamat_koordinat',
        'latitude',
        'longitude',
        'nomor_legalitas',
        'jarak_meter',
        'sudut_peta',
        'is_buka',
        'jam_buka',
        'jam_tutup',
        'hari_operasional',
        'target_bulanan',
    ];

    protected function casts(): array
    {
        return [
            'is_buka' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function averageRating(): float
    {
        $avg = $this->reviews()->avg('rating');
        return $avg ? round((float) $avg, 1) : 4.5;
    }

    public function jamKerjaLabel(): string
    {
        $buka = $this->jam_buka ?: '07:00';
        $tutup = $this->jam_tutup ?: '22:00';
        return "{$buka} - {$tutup} WIB";
    }

    /**
     * Cek apakah warung sedang beroperasi berdasarkan status toko & jam kerja WIB saat ini.
     */
    public function isOperatingNow(): bool
    {
        if (! $this->is_buka) {
            return false;
        }

        $buka = $this->jam_buka ?: '00:00';
        $tutup = $this->jam_tutup ?: '23:59';
        $nowTime = now()->format('H:i');

        if ($buka <= $tutup) {
            return $nowTime >= $buka && $nowTime <= $tutup;
        }

        // Mendukung warung buka lintas tengah malam (misal 18:00 - 02:00)
        return $nowTime >= $buka || $nowTime <= $tutup;
    }
}
