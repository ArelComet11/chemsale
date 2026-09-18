<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Notification;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
      Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Generate Snap Token untuk sebuah order, lalu simpan/refresh record di tabel payments.
     */
    public function createSnapToken(Order $order): Payment
    {
        $order->loadMissing(['items.product', 'customer']);

        $midtransOrderId = $order->invoice.'-'.time(); // unik tiap percobaan bayar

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

        $snapToken = Snap::getSnapToken($params);

        return Payment::updateOrCreate(
            ['order_id' => $order->id, 'status' => Payment::STATUS_PENDING],
            [
                'gross_amount' => $order->total,
                'snap_token' => $snapToken,
                'midtrans_order_id' => $midtransOrderId,
            ]
        );
    }

    /**
     * Cek status transaksi LANGSUNG ke API Midtrans (bukan lewat webhook).
     * Dipakai sebagai pengganti webhook untuk development lokal (localhost tidak bisa
     * menerima webhook dari internet). Dipanggil dari browser lewat callback onSuccess/
     * onPending Snap.js segera setelah pembayaran, jadi status di database langsung
     * ter-update tanpa perlu ngrok/domain publik.
     */
    public function syncStatus(Order $order): Order
    {
        $payment = $order->payments()->whereNotNull('midtrans_order_id')->latest()->first();

        if (! $payment || ! $payment->midtrans_order_id) {
            return $order;
        }

        $status = \Midtrans\Transaction::status($payment->midtrans_order_id);
        $status = json_decode(json_encode($status), true); // objek stdClass -> array

        $this->handleNotification($status);

        return $order->fresh(['payments', 'latestPayment']);
    }

    /**
     * Proses notifikasi/webhook dari Midtrans dan sinkronkan status order + payment.
     * Dipanggil dari endpoint POST /api/payment/callback.
     */
    public function handleNotification(array $payload): void
    {
        $notification = new Notification($payload);

        $orderIdRaw = $notification->order_id; // format: INV/2026/07/0001-<timestamp>
        $invoice = preg_replace('/-\d+$/', '', $orderIdRaw);
        $status = $notification->transaction_status;
        $fraud = $notification->fraud_status ?? null;

        $order = Order::where('invoice', $invoice)->first();

        if (! $order) {
            Log::warning('Midtrans callback: order tidak ditemukan', ['order_id' => $orderIdRaw]);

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

        $payment?->update([
            'transaction_id' => $notification->transaction_id,
            'payment_type' => $notification->payment_type,
            'status' => $paymentStatus,
            'raw_response' => $payload,
            'paid_at' => in_array($paymentStatus, [Payment::STATUS_SETTLEMENT, Payment::STATUS_CAPTURE])
                ? now()
                : null,
        ]);

        // Order otomatis pindah ke 'paid' hanya jika pembayaran sukses.
        if (in_array($paymentStatus, [Payment::STATUS_SETTLEMENT, Payment::STATUS_CAPTURE])) {
            $order->update(['status' => Order::STATUS_PAID]);
        } elseif (in_array($paymentStatus, [Payment::STATUS_CANCEL, Payment::STATUS_EXPIRE, Payment::STATUS_DENY])) {
            $order->update(['status' => Order::STATUS_DIBATALKAN]);
        }
    }
}
