<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    public const CATALOG_IMAGES = [
        'beras.jpeg',
        'minyak-goreng.jpg',
        'telur.jpeg',
        'gula-pasir.jpg',
        'tepung-terigu.jpg',
        'garam-dapur.jpg',
        'margarin.jpg',
        'kecap-manis.jpg',
        'saus-sambal.jpg',
        'gas-lpg-3kg.jpg',
        'air-galon.jpg',
        'air kemasan.jpeg',
        'indomie goreng cabe ijo.jpeg',
        'indomie soto.jpeg',
        'sarden-kaleng.jpg',
        'kopi-renceng.jpg',
        'teh-celup.jpg',
        'susu-kental-manis.jpg',
        'susu-uht.png',
        'sabun.jpeg',
        'deterjen-bubuk.jpg',
        'tisu-wajah.png',
    ];

    protected $fillable = [
        'store_id',
        'sku',
        'nama_produk',
        'kategori',
        'satuan',
        'harga',
        'stok',
        'stok_minimum',
        'gambar',
        'is_aktif',
        'vote_sesuai',
        'vote_kosong',
    ];

    protected function casts(): array
    {
        return [
            'is_aktif' => 'boolean',
        ];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(ProductVote::class);
    }

    /**
     * Mendukung foto dari upload JPG/PNG lokal, link URL eksternal HTTP(S), maupun katalog bawaan.
     */
    public function imageUrl(): string
    {
        if (! $this->gambar) {
            return '';
        }

        $value = trim($this->gambar);

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return filter_var($value, FILTER_VALIDATE_URL) !== false ? $value : '';
        }

        if (str_starts_with($value, 'uploads/')) {
            if (str_contains($value, '..') || ! preg_match('/^uploads\/[a-zA-Z0-9._\/-]+$/', $value)) {
                return '';
            }

            return asset($value);
        }

        return asset('images/' . rawurlencode(basename($value)));
    }
}
