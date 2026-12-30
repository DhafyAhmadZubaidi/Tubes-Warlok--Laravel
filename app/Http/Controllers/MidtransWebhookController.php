<?php

namespace App\Http\Controllers;

use App\Services\MidtransPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request, MidtransPaymentService $midtrans): JsonResponse
    {
        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signatureKey = (string) $request->input('signature_key', '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return response()->json(['ok' => false, 'message' => 'Payload tidak lengkap.'], 400);
        }

        if (! $midtrans->isValidSignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            return response()->json(['ok' => false, 'message' => 'Invalid signature key.'], 403);
        }

        // Fetch authoritative transaction state from Midtrans API instead of trusting unsigned body fields.
        try {
            $statusObj = $midtrans->fetchTransactionStatus($orderId);
        } catch (Throwable $e) {
            Log::warning('Midtrans webhook authoritative status lookup failed', [
                'order_id' => $orderId,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['ok' => false, 'message' => 'Gagal memverifikasi status transaksi ke Midtrans.'], 502);
        }

        $authOrderId = (string) ($statusObj->order_id ?? '');
        if ($authOrderId !== '' && $authOrderId !== $orderId) {
            return response()->json(['ok' => false, 'message' => 'Order ID tidak cocok.'], 422);
        }

        $transactionStatus = (string) ($statusObj->transaction_status ?? '');
        if ($transactionStatus === '') {
            return response()->json(['ok' => false, 'message' => 'Status transaksi tidak ditemukan.'], 422);
        }

        $fraudStatus = isset($statusObj->fraud_status) ? (string) $statusObj->fraud_status : null;
        $paymentType = isset($statusObj->payment_type) ? (string) $statusObj->payment_type : null;
        $authGrossAmount = isset($statusObj->gross_amount) ? (float) $statusObj->gross_amount : (float) $grossAmount;
        $currency = isset($statusObj->currency) ? (string) $statusObj->currency : null;

        $result = $midtrans->applyTransactionStatus(
            $orderId,
            $transactionStatus,
            $fraudStatus,
            $paymentType,
            $authGrossAmount,
            $currency
        );

        if ($result['payment_status'] === 'amount_mismatch') {
            return response()->json([
                'ok' => false,
                'payment_status' => $result['payment_status'],
                'message' => $result['message'],
            ], 422);
        }

        return response()->json([
            'ok' => true,
            'payment_status' => $result['payment_status'],
            'updated' => $result['updated'],
            'message' => $result['message'],
        ]);
    }
}
