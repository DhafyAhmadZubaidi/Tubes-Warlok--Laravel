<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Midtrans\Transaction;
use RuntimeException;
use Throwable;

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

        // midtrans-php v2.6.2 wipes default Authorization header if CURLOPT_HTTPHEADER is falsy when $curlOptions is non-empty.
        MidtransConfig::$curlOptions = [
            CURLOPT_HTTPHEADER => ['X-Warlok-Client: 1'],
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 15,
        ];
    }

    /**
     * Membuat Snap Token Midtrans dengan batas waktu kedaluwarsa sinkron terhadap batas_ambil reservasi.
     */
    public function createSnapToken(
        string $orderId,
        int $grossAmount,
        array $itemDetails,
        array $customerDetails,
        int $expiryMinutes = 30
    ): string {
        $this->configure();

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $itemDetails,
            'customer_details' => $customerDetails,
            'expiry' => [
                'start_time' => now('Asia/Jakarta')->format('Y-m-d H:i:s O'),
                'unit' => 'minute',
                'duration' => max(1, $expiryMinutes),
            ],
        ];

        return Snap::getSnapToken($params);
    }

    /**
     * Mengambil status transaksi langsung dari server Midtrans (otoritatif).
     */
    public function fetchTransactionStatus(string $orderId): object
    {
        $this->configure();

        $status = Transaction::status($orderId);

        return is_object($status) ? $status : (object) $status;
    }

    /**
     * Membatalkan/mengkedaluwarsakan transaksi Midtrans (best-effort) saat reservasi dibatalkan/ditolak/kedaluwarsa lokal.
     */
    public function cancelOrExpireTransaction(string $orderId): void
    {
        if ($orderId === '' || (string) config('midtrans.server_key') === '') {
            return;
        }

        try {
            $this->configure();
            Transaction::cancel($orderId);
        } catch (Throwable $e) {
            try {
                Transaction::expire($orderId);
            } catch (Throwable $inner) {
                Log::warning('Midtrans remote cancel/expire skipped', [
                    'order_id' => $orderId,
                    'error' => $inner->getMessage(),
                ]);
            }
        }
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
     * Menerapkan status transaksi Midtrans secara idempoten dengan verifikasi nominal,
     * penjagaan status terminal (cancelled/rejected), dan penanganan refund/chargeback.
     *
     * @return array{payment_status: string, message: string, updated: int}
     */
    public function applyTransactionStatus(
        string $midtransOrderId,
        string $transactionStatus,
        ?string $fraudStatus = null,
        ?string $paymentType = null,
        ?float $grossAmount = null,
        ?string $currency = null
    ): array {
        return DB::transaction(function () use (
            $midtransOrderId,
            $transactionStatus,
            $fraudStatus,
            $paymentType,
            $grossAmount,
            $currency
        ): array {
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

            if ($currency !== null && $currency !== '' && strtoupper($currency) !== 'IDR') {
                Log::warning('Midtrans currency mismatch', [
                    'order_id' => $midtransOrderId,
                    'currency' => $currency,
                ]);

                return [
                    'payment_status' => 'amount_mismatch',
                    'message' => 'Mata uang pembayaran tidak valid.',
                    'updated' => 0,
                ];
            }

            $expectedAmount = (int) $reservations->sum('total_harga');
            if ($grossAmount !== null && (int) round($grossAmount) !== $expectedAmount) {
                Log::warning('Midtrans gross_amount mismatch', [
                    'order_id' => $midtransOrderId,
                    'expected' => $expectedAmount,
                    'received' => $grossAmount,
                ]);

                return [
                    'payment_status' => 'amount_mismatch',
                    'message' => 'Nominal pembayaran Midtrans tidak sesuai dengan total reservasi.',
                    'updated' => 0,
                ];
            }

            $isPaid = $transactionStatus === 'settlement'
                || ($transactionStatus === 'capture' && $fraudStatus === 'accept');

            $isRefundOrDispute = in_array(
                $transactionStatus,
                ['refund', 'partial_refund', 'chargeback', 'partial_chargeback'],
                true
            );

            $isFailedOrExpired = in_array($transactionStatus, ['expire', 'cancel', 'deny'], true);

            if ($isPaid) {
                $now = now();
                $lateOnTerminal = false;

                foreach ($reservations as $res) {
                    if (in_array($res->status, ['cancelled', 'rejected'], true)) {
                        // Do not mark a terminal cancelled/rejected reservation (whose stock was already restored) as normal paid.
                        $lateOnTerminal = true;
                        $update = [
                            'payment_status' => 'paid_needs_refund',
                            'paid_at' => $res->paid_at ?? $now,
                        ];
                        if ($paymentType !== null && $paymentType !== '') {
                            $update['payment_type'] = $paymentType;
                        }
                        $res->update($update);
                        continue;
                    }

                    $update = [
                        'payment_status' => 'paid',
                        'paid_at' => $res->paid_at ?? $now,
                    ];
                    if ($paymentType !== null && $paymentType !== '') {
                        $update['payment_type'] = $paymentType;
                    }
                    $res->update($update);
                }

                if ($lateOnTerminal) {
                    Log::warning('Midtrans late settlement received on cancelled/rejected reservation', [
                        'order_id' => $midtransOrderId,
                    ]);

                    return [
                        'payment_status' => 'paid_needs_refund',
                        'message' => 'Pembayaran diterima setelah reservasi dibatalkan/kedaluwarsa. Pesanan ditandai perlu pengembalian dana (refund).',
                        'updated' => $reservations->count(),
                    ];
                }

                return [
                    'payment_status' => 'paid',
                    'message' => 'Pembayaran online berhasil diverifikasi (Lunas). Silakan tunjukkan kode tiket saat pengambilan di warung.',
                    'updated' => $reservations->count(),
                ];
            }

            if ($isRefundOrDispute) {
                $targetStatus = str_contains($transactionStatus, 'chargeback') ? 'disputed' : 'refunded';
                $productIds = $reservations->pluck('product_id')->unique()->sort()->values();
                $products = Product::whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($reservations as $res) {
                    $update = ['payment_status' => $targetStatus];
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

                return [
                    'payment_status' => $targetStatus,
                    'message' => $targetStatus === 'disputed'
                        ? 'Pembayaran mengalami sengketa (chargeback) di Midtrans.'
                        : 'Pembayaran telah dikembalikan (refund) di Midtrans.',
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
                    if (in_array($res->payment_status, ['paid', 'paid_needs_refund', 'refunded', 'disputed'], true)) {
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
                if (in_array($res->payment_status, ['paid', 'paid_needs_refund', 'refunded', 'disputed'], true)) {
                    continue;
                }
                if (in_array($res->status, ['cancelled', 'rejected'], true)) {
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
