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

    public function createSnapToken(Request $request)
    {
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
     * Dipanggil dari browser (callback onSuccess/onPending Snap.js, atau
     * tombol "Sudah Bayar? Cek Status") segera setelah customer selesai
     * bayar. Ini pengganti webhook untuk lokal/development.
     */
    public function sync(Request $request)
    {
        $data = $request->validate(['order_id' => ['required', 'integer', 'exists:orders,id']]);

        $order = Order::with('customer')->findOrFail($data['order_id']);
        abort_unless($order->customer->user_id === $request->user()->id, 403);

        $order = $this->midtrans->syncStatus($order);

        Log::info('[Payment/sync] Hasil sync untuk user', [
            'order_id' => $order->id,
            'status_order' => $order->status,
            'status_payment' => $order->latestPayment?->status,
        ]);

        return response()->json([
            'status' => $order->status,
            'payment_status' => $order->latestPayment?->status,
        ]);
    }

    /**
     * Webhook/callback resmi dari server Midtrans (bukan dari browser customer).
     * Endpoint publik, tidak pakai auth — diamankan dengan verifikasi
     * signature_key Midtrans di MidtransService::handleNotification().
     */
    public function callback(Request $request)
    {
        Log::info('[Payment/callback] Webhook diterima dari Midtrans', $request->except('signature_key'));

        $this->midtrans->handleNotification($request->all());

        return response()->json(['message' => 'OK']);
    }
}
