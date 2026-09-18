<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; 

class PaymentController extends Controller
{
    public function __construct(protected MidtransService $midtrans) {}

    /**
     * Dipanggil dari halaman detail order (web maupun Flutter) untuk mendapatkan Snap Token.
     */
    public function createSnapToken(Request $request)
    {

        Log::info('--- PROSES CREATESNAPTOKEN DIMULAI ---', ['request_data' => $request->all()]);
        $data = $request->validate(['order_id' => ['required', 'integer', 'exists:orders,id']]);

        $order = Order::with('customer')->findOrFail($data['order_id']);

        abort_unless($order->customer->user_id === $request->user()->id, 403);
        abort_unless($order->status === Order::STATUS_PENDING, 422, 'Order ini tidak bisa dibayar ulang.');

        $payment = $this->midtrans->createSnapToken($order);

        return response()->json([
            'snap_token' => $payment->snap_token,
            'order_id' => $order->id,
            'invoice' => $order->invoice,
        ]);
    }

    /**
     * Dipanggil dari browser (callback onSuccess/onPending Snap.js) segera setelah
     * customer selesai bayar. Ini pengganti webhook untuk lokal/development —
     * di production, webhook (method callback() di bawah) tetap jalan otomatis juga
     * sebagai lapisan kedua kalau customer keburu menutup browser sebelum sync ini terkirim.
     */
    public function sync(Request $request)
    {
        $data = $request->validate(['order_id' => ['required', 'integer', 'exists:orders,id']]);

        $order = Order::with('customer')->findOrFail($data['order_id']);
        abort_unless($order->customer->user_id === $request->user()->id, 403);

        $order = $this->midtrans->syncStatus($order);

        return response()->json([
            'status' => $order->status,
            'payment_status' => $order->latestPayment?->status,
        ]);
    }

    /**
     * Webhook/callback resmi dari server Midtrans (bukan dari browser customer).
     * Endpoint ini didaftarkan di dashboard Midtrans: Settings > Configuration > Payment Notification URL
     * Contoh: https://chemsale.test/api/payment/callback (untuk produksi harus domain publik, bukan .test lokal).
     */
    public function callback(Request $request)
    {
        $this->midtrans->handleNotification($request->all());

        return response()->json(['message' => 'OK']);
    }
}
