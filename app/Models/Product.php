<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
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

    /**
     * Mendukung foto dari upload JPG/PNG lokal, link URL eksternal, maupun katalog bawaan.
     */
    public function imageUrl(): string
    {
        if (! $this->gambar) {
            return '';
        }

        if (str_starts_with($this->gambar, 'http://') || str_starts_with($this->gambar, 'https://')) {
            return $this->gambar;
        }

        if (str_starts_with($this->gambar, 'uploads/')) {
            return asset($this->gambar);
        }

        return asset('images/' . rawurlencode($this->gambar));
    }
}
