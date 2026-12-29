<?php

namespace App\Http\Controllers;

use App\Services\MidtransPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request, MidtransPaymentService $midtrans): JsonResponse
    {
        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signatureKey = (string) $request->input('signature_key', '');
        $transactionStatus = (string) $request->input('transaction_status', '');
        $fraudStatus = $request->input('fraud_status');
        $paymentType = $request->input('payment_type');

        if ($orderId === '' || $transactionStatus === '') {
            return response()->json(['ok' => false, 'message' => 'Payload tidak lengkap.'], 400);
        }

        if (! $midtrans->isValidSignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            return response()->json(['ok' => false, 'message' => 'Invalid signature key.'], 403);
        }

        $result = $midtrans->applyTransactionStatus(
            $orderId,
            $transactionStatus,
            is_string($fraudStatus) ? $fraudStatus : null,
            is_string($paymentType) ? $paymentType : null
        );

        return response()->json([
            'ok' => true,
            'payment_status' => $result['payment_status'],
            'updated' => $result['updated'],
            'message' => $result['message'],
        ]);
    }
}
