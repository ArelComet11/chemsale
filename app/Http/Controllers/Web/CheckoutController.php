<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(protected OrderService $orderService) {}

    public function index(): View
    {
        return view('web.checkout');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'alamat' => ['required', 'string'],
            'kota' => ['required', 'string', 'max:100'],
            'provinsi' => ['required', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
            'kurir' => ['nullable', 'string', 'max:50'],
            'ongkir' => ['nullable', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string'],
        ]);

        $customer = auth()->user()->customer;
        abort_unless($customer, 422, 'Data customer tidak ditemukan.');

        $order = $this->orderService->checkout($customer, $data, $data['catatan'] ?? null);

        return redirect()->route('order.detail', $order->invoice)
            ->with('success', 'Order berhasil dibuat, silakan lanjutkan pembayaran.');
    }

    public function riwayat(): View
    {
        $customer = auth()->user()->customer;

        $orders = $customer
            ? $customer->orders()->latest('tanggal')->paginate(10)
            : Order::whereRaw('1 = 0')->paginate(10); // hasil kosong tapi tetap objek paginator, aman untuk view

        return view('web.riwayat', compact('orders'));
    }

    public function detail(Order $order): View
    {
        abort_unless($order->customer_id === auth()->user()->customer?->id, 403);
        $order->load(['items.product', 'shipping', 'latestPayment']);

        return view('web.order-detail', compact('order'));
    }
}
