<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Store extends Model
{
    public const CAMPUS_LAT = -6.9733;

    public const CAMPUS_LNG = 107.6305;

    public const HARI_OPERASIONAL_OPTIONS = [
        'Senin - Minggu',
        'Senin - Sabtu',
        'Senin - Jumat',
        'Setiap Hari (24 Jam)',
    ];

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

    protected static function booted(): void
    {
        // Always derive jarak_meter from coordinates so every create/update path stays consistent.
        static::saving(function (Store $store): void {
            if ($store->latitude !== null && $store->longitude !== null) {
                $store->jarak_meter = self::calculateDistanceMeters(
                    (float) $store->latitude,
                    (float) $store->longitude
                );
            }
        });
    }

    public static function calculateDistanceMeters(float $lat, float $lng): int
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat - self::CAMPUS_LAT);
        $dLng = deg2rad($lng - self::CAMPUS_LNG);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad(self::CAMPUS_LAT)) * cos(deg2rad($lat))
            * sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return max(20, (int) round($earthRadius * $c));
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

    /**
     * Rating toko = rata-rata dari rating pelayanan dan rating produk.
     * Rating produk dirata-rata per produk terlebih dahulu.
     * Satu-satunya rumus rating toko, dipakai konsumen & merchant.
     */
    public function averageRating(?Collection $preloadedReviews = null): ?float
    {
        $reviews = $preloadedReviews ?? $this->reviews()->get();

        $pelayanan = $reviews->whereNull('product_id')->avg('rating');

        $produk = $reviews->whereNotNull('product_id')
            ->groupBy('product_id')
            ->map(fn ($ulasanProduk) => $ulasanProduk->avg('rating'))
            ->avg();

        $final = collect([$pelayanan, $produk])
            ->filter(fn ($nilai) => $nilai !== null)
            ->avg();

        return $final !== null ? round((float) $final, 1) : null;
    }

    public function jamKerjaLabel(): string
    {
        if (str_contains(strtolower((string) $this->hari_operasional), '24 jam')) {
            return '24 Jam';
        }

        $buka = $this->jam_buka ?: '07:00';
        $tutup = $this->jam_tutup ?: '22:00';

        return "{$buka} - {$tutup} WIB";
    }

    /**
     * Cek apakah warung sedang beroperasi berdasarkan status toko, hari operasional, & jam kerja WIB.
     */
    public function isOperatingNow(?Carbon $now = null): bool
    {
        if (! $this->is_buka) {
            return false;
        }

        $now = $now ? $now->copy() : now();
        $hari = strtolower(trim((string) ($this->hari_operasional ?: 'Senin - Minggu')));

        if (str_contains($hari, '24 jam')) {
            return true;
        }

        $dayOfWeek = $now->dayOfWeekIso; // 1 = Senin .. 7 = Minggu
        if (str_contains($hari, 'senin - jumat') && $dayOfWeek > 5) {
            return false;
        }
        if (str_contains($hari, 'senin - sabtu') && $dayOfWeek > 6) {
            return false;
        }

        $bukaMinutes = self::parseTimeToMinutes($this->jam_buka ?: '00:00', 0);
        $tutupMinutes = self::parseTimeToMinutes($this->jam_tutup ?: '23:59', 23 * 60 + 59);
        $nowMinutes = ($now->hour * 60) + $now->minute;

        if ($bukaMinutes <= $tutupMinutes) {
            return $nowMinutes >= $bukaMinutes && $nowMinutes <= $tutupMinutes;
        }

        // Mendukung warung buka lintas tengah malam (misal 18:00 - 02:00)
        return $nowMinutes >= $bukaMinutes || $nowMinutes <= $tutupMinutes;
    }

    private static function parseTimeToMinutes(?string $time, int $fallback): int
    {
        if ($time === null || ! preg_match('/^(\d{1,2}):(\d{2})$/', trim($time), $m)) {
            return $fallback;
        }

        $h = (int) $m[1];
        $min = (int) $m[2];
        if ($h > 23 || $min > 59) {
            return $fallback;
        }

        return ($h * 60) + $min;
    }
}