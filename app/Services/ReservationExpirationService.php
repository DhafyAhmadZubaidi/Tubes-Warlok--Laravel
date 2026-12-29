<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;

class ReservationExpirationService
{
    /**
     * Membatalkan reservasi aktif (pending/ready) yang sudah melewati batas_ambil
     * dan mengembalikan stok produk secara atomik dengan row locking.
     */
    public function expireOverdue(?int $userId = null, ?int $storeId = null): int
    {
        $overdueIds = Reservation::query()
            ->whereIn('status', ['pending', 'ready'])
            ->whereIn('payment_status', ['unpaid', 'pending_payment'])
            ->whereNotNull('batas_ambil')
            ->where('batas_ambil', '<', now())
            ->when($userId !== null, fn ($q) => $q->where('user_id', $userId))
            ->when($storeId !== null, fn ($q) => $q->where('store_id', $storeId))
            ->orderBy('id')
            ->pluck('id');

        if ($overdueIds->isEmpty()) {
            return 0;
        }

        return DB::transaction(function () use ($overdueIds): int {
            $reservations = Reservation::whereIn('id', $overdueIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $eligible = $reservations->filter(function (Reservation $res): bool {
                return in_array($res->status, ['pending', 'ready'], true)
                    && in_array($res->payment_status, ['unpaid', 'pending_payment'], true)
                    && $res->batas_ambil !== null
                    && $res->batas_ambil->isPast();
            });

            if ($eligible->isEmpty()) {
                return 0;
            }

            $productIds = $eligible->pluck('product_id')->unique()->sort()->values();
            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $expiredCount = 0;

            foreach ($eligible as $res) {
                $update = ['status' => 'cancelled'];
                if ($res->payment_status === 'pending_payment') {
                    $update['payment_status'] = 'expired';
                }
                $res->update($update);

                $product = $products->get($res->product_id);
                if ($product) {
                    $product->increment('stok', $res->jumlah);
                }
                $expiredCount++;
            }

            return $expiredCount;
        });
    }
}
