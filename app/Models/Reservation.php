<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'kode_reservasi',
        'user_id',
        'store_id',
        'product_id',
        'jumlah',
        'total_harga',
        'durasi_menit',
        'metode_bayar',
        'status',
        'batas_ambil',
    ];

    protected function casts(): array
    {
        return [
            'batas_ambil' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
