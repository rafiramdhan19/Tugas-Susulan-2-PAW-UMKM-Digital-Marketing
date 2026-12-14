<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey    = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    /** Total tagihan order. Ganti 'total' jika nama kolom Anda berbeda. */
    private function amount(Order $order): int
    {
        return (int) $order->total;
    }

    /** Buat Snap token untuk sebuah order. */
    public function pay(Order $order): JsonResponse
    {
        abort_unless($order->buyer_id === auth()->id(), 403);

        if ($order->status !== 'pending') {
            return response()->json(['message' => 'Order ini tidak menunggu pembayaran.'], 422);
        }

        if ($order->snap_token) {
            return response()->json(['snap_token' => $order->snap_token]);
        }

        $midtransOrderId = 'ORD-' . $order->id . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id'     => $midtransOrderId,
                'gross_amount' => $this->amount($order),
            ],
            'customer_details' => [
                'first_name' => auth()->user()->name,
                'email'      => auth()->user()->email,
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
        } catch (\Throwable $e) {
            Log::error('Midtrans getSnapToken gagal: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal membuat pembayaran: ' . $e->getMessage()], 500);
        }

        $order->update([
            'midtrans_order_id' => $midtransOrderId,
            'snap_token'        => $snapToken,
        ]);

        return response()->json(['snap_token' => $snapToken]);
    }

    /** Cek status langsung ke Midtrans (berguna di localhost). */
    public function syncStatus(Order $order): JsonResponse
    {
        abort_unless($order->buyer_id === auth()->id(), 403);

        if ($order->midtrans_order_id) {
            try {
                $status = (array) Transaction::status($order->midtrans_order_id);
                $this->applyStatus(
                    $order,
                    $status['transaction_status'] ?? '',
                    $status['fraud_status'] ?? null,
                    $status['payment_type'] ?? null
                );
            } catch (\Throwable $e) {
                Log::warning('Midtrans status check gagal: ' . $e->getMessage());
            }
        }

        return response()->json(['status' => $order->fresh()->status]);
    }

    /** Webhook dari Midtrans (POST /midtrans/notification). */
    public function notification(Request $request): JsonResponse
    {
        $data = $request->all();

        $orderId     = $data['order_id'] ?? '';
        $statusCode  = $data['status_code'] ?? '';
        $grossAmount = $data['gross_amount'] ?? '';
        $signature   = $data['signature_key'] ?? '';

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . config('services.midtrans.server_key'));
        if (! hash_equals($expected, $signature)) {
            Log::warning('Midtrans signature tidak valid', ['order_id' => $orderId]);
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $order = Order::where('midtrans_order_id', $orderId)->first();
        if (! $order) {
            return response()->json(['message' => 'Order tidak ditemukan'], 404);
        }

        if ((int) round((float) $grossAmount) !== $this->amount($order)) {
            Log::warning('Midtrans nominal tidak cocok', ['order_id' => $orderId]);
            return response()->json(['message' => 'Amount mismatch'], 422);
        }

        $this->applyStatus(
            $order,
            $data['transaction_status'] ?? '',
            $data['fraud_status'] ?? null,
            $data['payment_type'] ?? null
        );

        return response()->json(['message' => 'OK']);
    }

    private function applyStatus(Order $order, string $transactionStatus, ?string $fraudStatus, ?string $paymentType): void
    {
        DB::transaction(function () use ($order, $transactionStatus, $fraudStatus, $paymentType) {
            $order = Order::whereKey($order->id)->lockForUpdate()->first();

            if (! $order || $order->status !== 'pending') {
                return;
            }

            $isPaid = $transactionStatus === 'settlement'
                || ($transactionStatus === 'capture' && $fraudStatus === 'accept');

            if ($isPaid) {
                $order->update([
                    'status'       => 'paid',
                    'paid_at'      => now(),
                    'payment_type' => $paymentType ?? $order->payment_type,
                ]);
            } elseif ($transactionStatus === 'expire') {
                $order->update(['status' => 'cancelled', 'snap_token' => null]);
                $order->restock();
            } elseif (in_array($transactionStatus, ['deny', 'cancel', 'failure'], true)) {
                $order->update(['snap_token' => null]);
            }
        });
    }
}