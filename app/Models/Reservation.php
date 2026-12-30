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
        'payment_status',
        'midtrans_order_id',
        'snap_token',
        'payment_type',
        'paid_at',
        'completed_at',
        'status',
        'batas_ambil',
    ];

    protected function casts(): array
    {
        return [
            'batas_ambil' => 'datetime',
            'paid_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function isOnlinePayment(): bool
    {
        return $this->metode_bayar === 'Bayar Online (Midtrans Snap)'
            || ! empty($this->midtrans_order_id);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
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
