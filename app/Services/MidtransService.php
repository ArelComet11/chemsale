<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use Symfony\Component\HttpKernel\Exception\HttpException;

class MidtransService
{
    public function __construct(protected OrderService $orderService)
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = config('services.midtrans.is_sanitized');
        Config::$is3ds = config('services.midtrans.is_3ds');

        if (empty(Config::$serverKey)) {
            Log::warning('[Midtrans] MIDTRANS_SERVER_KEY kosong di .env — semua request ke Midtrans akan gagal.');
        }
    }

    public function createSnapToken(Order $order): Payment
    {
        $order->loadMissing(['items.product', 'customer']);

        $midtransOrderId = $order->invoice.'-'.time();

        $params = [
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => (int) round($order->total),
            ],
            'customer_details' => [
                'first_name' => $order->customer->nama,
                'email' => $order->customer->email,
                'phone' => $order->customer->telepon,
            ],
            'item_details' => $order->items->map(fn ($item) => [
                'id' => (string) $item->product_id,
                'price' => (int) round($item->harga),
                'quantity' => $item->qty,
                'name' => Str::limit($item->product->nama_produk, 50, ''),
            ])->push([
                'id' => 'ONGKIR',
                'price' => (int) round($order->ongkir),
                'quantity' => 1,
                'name' => 'Ongkos Kirim',
            ])->toArray(),
        ];

        Log::info('[Midtrans] Membuat Snap Token', ['order_id' => $order->id, 'midtrans_order_id' => $midtransOrderId, 'total' => $order->total]);

        try {
            $snapToken = Snap::getSnapToken($params);
        } catch (\Throwable $e) {
            Log::error('[Midtrans] GAGAL membuat Snap Token: '.$e->getMessage(), ['order_id' => $order->id]);
            throw $e;
        }

        Log::info('[Midtrans] Snap Token berhasil dibuat', ['order_id' => $order->id]);

        return Payment::updateOrCreate(
            ['order_id' => $order->id, 'status' => Payment::STATUS_PENDING],
            [
                'gross_amount' => $order->total,
                'snap_token' => $snapToken,
                'midtrans_order_id' => $midtransOrderId,
            ]
        );
    }

    public function syncStatus(Order $order): Order
    {
        $payment = $order->payments()->whereNotNull('midtrans_order_id')->latest()->first();

        if (! $payment || ! $payment->midtrans_order_id) {
            Log::warning('[Midtrans] syncStatus: tidak ada record payment dengan midtrans_order_id untuk order ini.', ['order_id' => $order->id]);

            return $order;
        }

        Log::info('[Midtrans] syncStatus: cek status ke Midtrans', ['order_id' => $order->id, 'midtrans_order_id' => $payment->midtrans_order_id]);

        try {
            $status = Transaction::status($payment->midtrans_order_id);
        } catch (\Throwable $e) {
            Log::error('[Midtrans] syncStatus GAGAL cek status ke Midtrans: '.$e->getMessage(), [
                'order_id' => $order->id,
                'midtrans_order_id' => $payment->midtrans_order_id,
            ]);

            return $order;
        }

        $payload = json_decode(json_encode($status), true);

        Log::info('[Midtrans] syncStatus: respons dari Midtrans', ['order_id' => $order->id, 'response' => $payload]);

        // Hasil direct server-to-server Transaction::status() dapat diproses tanpa memverifikasi signature webhook.
        $this->handleNotification($payload, verifySignature: false);

        return $order->fresh(['payments', 'latestPayment']);
    }

    /**
     * Webhook/callback resmi dari server Midtrans atau hasil syncStatus().
     * Memverifikasi signature_key, nominal gross_amount, mencegah duplikasi & regresi status,
     * serta mengembalikan stok bila transaksi gagal/kadaluarsa.
     */
    public function handleNotification(array $payload, bool $verifySignature = true): void
    {
        $orderIdRaw = $payload['order_id'] ?? null;
        $status = $payload['transaction_status'] ?? null;
        $fraud = $payload['fraud_status'] ?? null;
        $transactionId = $payload['transaction_id'] ?? null;
        $paymentType = $payload['payment_type'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;

        if (! $orderIdRaw || ! $status) {
            Log::error('[Midtrans] handleNotification: payload tidak lengkap.', ['payload' => $payload]);

            return;
        }

        if ($verifySignature) {
            $serverKey = (string) config('services.midtrans.server_key');
            $signatureKey = (string) ($payload['signature_key'] ?? '');
            $expectedSignature = hash('sha512', $orderIdRaw.(string) $statusCode.(string) $grossAmount.$serverKey);

            if ($serverKey === '' || $signatureKey === '' || ! hash_equals($expectedSignature, $signatureKey)) {
                Log::warning('[Midtrans] Signature webhook tidak valid.', ['order_id_raw' => $orderIdRaw]);
                throw new HttpException(403, 'Invalid Midtrans signature.');
            }
        }

        $invoice = preg_replace('/-\d+$/', '', $orderIdRaw);

        DB::transaction(function () use ($orderIdRaw, $invoice, $status, $fraud, $transactionId, $paymentType, $grossAmount, $payload) {
            $order = Order::where('invoice', $invoice)->lockForUpdate()->first();

            if (! $order) {
                Log::error('[Midtrans] Order tidak ditemukan untuk invoice.', [
                    'order_id_raw' => $orderIdRaw,
                    'invoice' => $invoice,
                ]);

                return;
            }

            if ($grossAmount !== null && (int) round((float) $grossAmount) !== (int) round((float) $order->total)) {
                Log::error('[Midtrans] Nominal pembayaran tidak sesuai dengan total order.', [
                    'order_id' => $order->id,
                    'expected_total' => $order->total,
                    'gross_amount' => $grossAmount,
                ]);

                return;
            }

            $payment = $order->payments()
                ->where('midtrans_order_id', $orderIdRaw)
                ->lockForUpdate()
                ->first()
                ?? $order->payments()->lockForUpdate()->latest()->first();

            if (! $payment) {
                Log::error('[Midtrans] Record payment tidak ditemukan.', ['order_id' => $order->id]);

                return;
            }

            $paymentStatus = match (true) {
                $status === 'capture' && $fraud === 'accept' => Payment::STATUS_CAPTURE,
                $status === 'settlement' => Payment::STATUS_SETTLEMENT,
                $status === 'pending' => Payment::STATUS_PENDING,
                $status === 'deny' => Payment::STATUS_DENY,
                $status === 'cancel' => Payment::STATUS_CANCEL,
                $status === 'expire' => Payment::STATUS_EXPIRE,
                $status === 'refund' => Payment::STATUS_REFUND,
                default => Payment::STATUS_FAILURE,
            };

            // Pencegahan duplicate webhook identik & regresi status dari pembayaran yang sudah sukses.
            if ($payment->status === $paymentStatus && $transactionId && $payment->transaction_id === $transactionId) {
                Log::info('[Midtrans] Duplicate webhook diabaikan (idempotent).', [
                    'order_id' => $order->id,
                    'transaction_id' => $transactionId,
                    'status' => $paymentStatus,
                ]);

                return;
            }

            if ($payment->isSuccessful() && $paymentStatus !== Payment::STATUS_REFUND) {
                Log::warning('[Midtrans] Mencegah regresi status pembayaran yang sudah sukses.', [
                    'order_id' => $order->id,
                    'current_status' => $payment->status,
                    'incoming_status' => $paymentStatus,
                ]);

                return;
            }

            if ($order->status === Order::STATUS_DIBATALKAN && $paymentStatus === Payment::STATUS_PENDING) {
                return;
            }

            $payment->update([
                'transaction_id' => $transactionId ?? $payment->transaction_id,
                'payment_type' => $paymentType ?? $payment->payment_type,
                'status' => $paymentStatus,
                'raw_response' => $payload,
                'paid_at' => in_array($paymentStatus, [Payment::STATUS_SETTLEMENT, Payment::STATUS_CAPTURE], true)
                    ? ($payment->paid_at ?? now())
                    : $payment->paid_at,
            ]);

            if (in_array($paymentStatus, [Payment::STATUS_SETTLEMENT, Payment::STATUS_CAPTURE], true)) {
                if ($order->status === Order::STATUS_PENDING) {
                    $order->update(['status' => Order::STATUS_PAID]);
                }
            } elseif (in_array($paymentStatus, [Payment::STATUS_CANCEL, Payment::STATUS_EXPIRE, Payment::STATUS_DENY], true)) {
                if ($order->status === Order::STATUS_PENDING) {
                    $this->orderService->restoreStock($order);
                    $order->update(['status' => Order::STATUS_DIBATALKAN]);
                }
            }
        });
    }
}
