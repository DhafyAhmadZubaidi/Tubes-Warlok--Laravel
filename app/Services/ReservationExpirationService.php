<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;

class ReservationExpirationService
{
    /**
     * Membatalkan reservasi aktif (pending/ready) yang sudah melewati batas_ambil,
     * mengembalikan stok produk secara atomik, dan membatalkan transaksi Midtrans terkait.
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

        $expiredOrderIds = [];

        $expiredCount = DB::transaction(function () use ($overdueIds, &$expiredOrderIds): int {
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

            $count = 0;

            foreach ($eligible as $res) {
                $update = ['status' => 'cancelled'];
                if ($res->payment_status === 'pending_payment') {
                    $update['payment_status'] = 'expired';
                    if (! empty($res->midtrans_order_id)) {
                        $expiredOrderIds[$res->midtrans_order_id] = true;
                    }
                }
                $res->update($update);

                $product = $products->get($res->product_id);
                if ($product) {
                    $product->increment('stok', $res->jumlah);
                }
                $count++;
            }

            return $count;
        });

        if (! empty($expiredOrderIds)) {
            $midtrans = app(MidtransPaymentService::class);
            foreach (array_keys($expiredOrderIds) as $orderId) {
                $midtrans->cancelOrExpireTransaction($orderId);
            }
        }

        return $expiredCount;
    }
}
