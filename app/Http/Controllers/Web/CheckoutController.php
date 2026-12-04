<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Services\OrderService;
use App\Support\ShippingRates;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(protected OrderService $orderService) {}

    public function index(): View|RedirectResponse
    {
        $items = Cart::with('product')->where('user_id', auth()->id())->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong.');
        }

        return view('web.checkout', [
            'items' => $items,
            'couriers' => ShippingRates::couriers(),
            'customer' => auth()->user()->customer,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'alamat' => ['required', 'string'],
            'kota' => ['required', 'string', 'max:100'],
            'provinsi' => ['required', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
            'kurir' => ['required', 'string', Rule::in(array_keys(ShippingRates::couriers()))],
            'catatan' => ['nullable', 'string'],
        ]);

        // Ongkir ditentukan server dari tarif kurir — tidak dari input pelanggan.
        $data['ongkir'] = ShippingRates::for($data['kurir']);

        $customer = auth()->user()->customer;
        abort_unless($customer, 422, 'Data customer tidak ditemukan.');

        $order = $this->orderService->checkout($customer, $data, $data['catatan'] ?? null);

        return redirect()->route('order.detail', $order->invoice)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.');
    }

    public function riwayat(Request $request): View
    {
        $customer = auth()->user()->customer;
        $status = $request->string('status')->toString() ?: null;

        $orders = $customer
            ? $customer->orders()->withCount('items')->status($status)->latest('tanggal')->paginate(10)->withQueryString()
            : Order::whereRaw('1 = 0')->paginate(10); // hasil kosong tapi tetap objek paginator, aman untuk view

        return view('web.riwayat', compact('orders', 'status'));
    }

    public function detail(Order $order): View
    {
        abort_unless($order->customer_id === auth()->user()->customer?->id, 403);
        $order->load(['items.product' => fn ($q) => $q->withTrashed(), 'shipping', 'latestPayment']);

        return view('web.order-detail', compact('order'));
    }
}
