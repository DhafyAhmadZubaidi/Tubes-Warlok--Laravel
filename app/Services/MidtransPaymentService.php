<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Midtrans\Transaction;
use RuntimeException;

class MidtransPaymentService
{
    public function configure(): void
    {
        $serverKey = (string) config('midtrans.server_key');
        if ($serverKey === '') {
            throw new RuntimeException('Konfigurasi MIDTRANS_SERVER_KEY belum diatur di file .env.');
        }

        MidtransConfig::$serverKey = $serverKey;
        MidtransConfig::$isProduction = (bool) config('midtrans.is_production', false);
        MidtransConfig::$isSanitized = (bool) config('midtrans.is_sanitized', true);
        MidtransConfig::$is3ds = (bool) config('midtrans.is_3ds', true);
    }

    /**
     * Membuat Snap Token Midtrans untuk 1 order gabungan.
     */
    public function createSnapToken(
        string $orderId,
        int $grossAmount,
        array $itemDetails,
        array $customerDetails
    ): string {
        $this->configure();

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $itemDetails,
            'customer_details' => $customerDetails,
        ];

        return Snap::getSnapToken($params);
    }

    /**
     * Mengambil status transaksi langsung dari server Midtrans.
     */
    public function fetchTransactionStatus(string $orderId): object
    {
        $this->configure();

        $status = Transaction::status($orderId);

        return is_object($status) ? $status : (object) $status;
    }

    /**
     * Validasi signature_key webhook resmi Midtrans (SHA-512).
     */
    public function isValidSignature(
        string $orderId,
        string $statusCode,
        string $grossAmount,
        string $signatureKey
    ): bool {
        $serverKey = (string) config('midtrans.server_key');
        if ($serverKey === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expected, $signatureKey);
    }

    /**
     * Menerapkan status transaksi Midtrans secara idempoten dengan DB::transaction + lockForUpdate.
     *
     * @return array{payment_status: string, message: string, updated: int}
     */
    public function applyTransactionStatus(
        string $midtransOrderId,
        string $transactionStatus,
        ?string $fraudStatus = null,
        ?string $paymentType = null
    ): array {
        return DB::transaction(function () use ($midtransOrderId, $transactionStatus, $fraudStatus, $paymentType): array {
            $reservations = Reservation::where('midtrans_order_id', $midtransOrderId)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($reservations->isEmpty()) {
                return [
                    'payment_status' => 'unknown',
                    'message' => 'Order pembayaran tidak ditemukan.',
                    'updated' => 0,
                ];
            }

            $isPaid = $transactionStatus === 'settlement'
                || ($transactionStatus === 'capture' && ($fraudStatus === null || $fraudStatus === 'accept'));

            $isFailedOrExpired = in_array($transactionStatus, ['expire', 'cancel', 'deny'], true);

            if ($isPaid) {
                $now = now();
                foreach ($reservations as $res) {
                    $update = [
                        'payment_status' => 'paid',
                        'paid_at' => $res->paid_at ?? $now,
                    ];
                    if ($paymentType !== null && $paymentType !== '') {
                        $update['payment_type'] = $paymentType;
                    }
                    $res->update($update);
                }

                return [
                    'payment_status' => 'paid',
                    'message' => 'Pembayaran online berhasil diverifikasi (Lunas). Silakan tunjukkan kode tiket saat pengambilan di warung.',
                    'updated' => $reservations->count(),
                ];
            }

            if ($isFailedOrExpired) {
                $targetPaymentStatus = $transactionStatus === 'expire' ? 'expired' : 'failed';
                $productIds = $reservations->pluck('product_id')->unique()->sort()->values();
                $products = Product::whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($reservations as $res) {
                    if ($res->payment_status === 'paid') {
                        continue;
                    }

                    $update = ['payment_status' => $targetPaymentStatus];
                    if ($paymentType !== null && $paymentType !== '') {
                        $update['payment_type'] = $paymentType;
                    }

                    if (in_array($res->status, ['pending', 'ready'], true)) {
                        $update['status'] = 'cancelled';
                        $res->update($update);

                        $product = $products->get($res->product_id);
                        if ($product) {
                            $product->increment('stok', $res->jumlah);
                        }
                    } else {
                        $res->update($update);
                    }
                }

                $msg = $targetPaymentStatus === 'expired'
                    ? 'Pembayaran online kedaluwarsa. Reservasi dibatalkan dan stok produk telah dikembalikan.'
                    : 'Pembayaran online gagal/dibatalkan. Reservasi dibatalkan dan stok produk telah dikembalikan.';

                return [
                    'payment_status' => $targetPaymentStatus,
                    'message' => $msg,
                    'updated' => $reservations->count(),
                ];
            }

            // Status pending atau capture challenge
            foreach ($reservations as $res) {
                if ($res->payment_status === 'paid') {
                    continue;
                }
                $update = ['payment_status' => 'pending_payment'];
                if ($paymentType !== null && $paymentType !== '') {
                    $update['payment_type'] = $paymentType;
                }
                $res->update($update);
            }

            return [
                'payment_status' => 'pending_payment',
                'message' => 'Pembayaran masih menunggu penyelesaian di Midtrans. Silakan selesaikan pembayaran lalu klik Cek Status Bayar.',
                'updated' => $reservations->count(),
            ];
        });
    }
}
