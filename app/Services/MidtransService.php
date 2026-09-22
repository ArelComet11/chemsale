<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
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
                'name' => \Illuminate\Support\Str::limit($item->product->nama_produk, 50, ''),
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

        // Objek stdClass hasil Transaction::status() diubah jadi array asosiatif
        // biasa, supaya handleNotification() bisa membaca field-nya secara
        // seragam baik dari sini maupun dari webhook (yang juga berupa array).
        $payload = json_decode(json_encode($status), true);

        Log::info('[Midtrans] syncStatus: respons dari Midtrans', ['order_id' => $order->id, 'response' => $payload]);

        $this->handleNotification($payload);

        return $order->fresh(['payments', 'latestPayment']);
    }

    /**
     * Webhook/callback resmi dari server Midtrans, ATAU dipanggil manual dari
     * syncStatus() di atas. $payload adalah array asosiatif biasa.
     *
     * CATATAN PENTING: sengaja TIDAK memakai kelas Midtrans\Notification di
     * sini. Kelas itu ternyata memanggil file_get_contents() terhadap
     * argumennya sendiri kalau argumennya bukan null, dan akan ERROR kalau
     * diberi array PHP ("file_get_contents(): Argument #1 ($filename) must
     * be of type string, array given") — jadi field-nya kita baca langsung
     * dari array, lebih aman dan lebih mudah dilacak kalau ada masalah.
     */
    public function handleNotification(array $payload): void
    {
        $orderIdRaw = $payload['order_id'] ?? null;
        $status = $payload['transaction_status'] ?? null;
        $fraud = $payload['fraud_status'] ?? null;
        $transactionId = $payload['transaction_id'] ?? null;
        $paymentType = $payload['payment_type'] ?? null;

        if (! $orderIdRaw || ! $status) {
            Log::error('[Midtrans] handleNotification: payload tidak lengkap (order_id/transaction_status kosong).', ['payload' => $payload]);

            return;
        }

        $invoice = preg_replace('/-\d+$/', '', $orderIdRaw);

        Log::info('[Midtrans] handleNotification', [
            'order_id_raw' => $orderIdRaw,
            'invoice_hasil_parse' => $invoice,
            'transaction_status' => $status,
            'fraud_status' => $fraud,
        ]);

        $order = Order::where('invoice', $invoice)->first();

        if (! $order) {
            Log::error('[Midtrans] handleNotification: ORDER TIDAK DITEMUKAN untuk invoice hasil parse ini.', [
                'order_id_raw' => $orderIdRaw,
                'invoice_hasil_parse' => $invoice,
            ]);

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

        $payment = $order->payments()->latest()->first();

        if (! $payment) {
            Log::error('[Midtrans] handleNotification: order ditemukan tapi TIDAK ADA record payment sama sekali.', ['order_id' => $order->id]);

            return;
        }

        $payment->update([
            'transaction_id' => $transactionId,
            'payment_type' => $paymentType,
            'status' => $paymentStatus,
            'raw_response' => $payload,
            'paid_at' => in_array($paymentStatus, [Payment::STATUS_SETTLEMENT, Payment::STATUS_CAPTURE])
                ? now()
                : null,
        ]);

        $orderStatusSebelum = $order->status;

        if (in_array($paymentStatus, [Payment::STATUS_SETTLEMENT, Payment::STATUS_CAPTURE])) {
            $order->update(['status' => Order::STATUS_PAID]);
        } elseif (in_array($paymentStatus, [Payment::STATUS_CANCEL, Payment::STATUS_EXPIRE, Payment::STATUS_DENY])) {
            $order->update(['status' => Order::STATUS_DIBATALKAN]);
        }

        Log::info('[Midtrans] handleNotification: SELESAI, status order di-update', [
            'order_id' => $order->id,
            'invoice' => $order->invoice,
            'payment_status_baru' => $paymentStatus,
            'order_status_sebelum' => $orderStatusSebelum,
            'order_status_sesudah' => $order->fresh()->status,
        ]);
    }
}
