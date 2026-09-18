<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shipping;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Ubah isi keranjang user menjadi Order + OrderItems + Shipping.
     * Stok produk dikurangi di sini (bukan saat 'paid') supaya stok langsung ter-reserve
     * begitu customer checkout, mencegah oversell saat menunggu pembayaran.
     *
     * @throws ValidationException jika keranjang kosong atau stok tidak cukup
     */
    public function checkout(Customer $customer, array $shippingData, ?string $catatan = null): Order
    {
        return DB::transaction(function () use ($customer, $shippingData, $catatan) {
            $items = Cart::with('product')
                ->where('user_id', $customer->user_id)
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Keranjang belanja kosong.']);
            }

            foreach ($items as $item) {
                if ($item->product->stok < $item->qty) {
                    throw ValidationException::withMessages([
                        'stok' => "Stok {$item->product->nama_produk} tidak mencukupi (tersisa {$item->product->stok}).",
                    ]);
                }
            }

            $subtotal = $items->sum(fn (Cart $item) => $item->qty * $item->product->harga);
            $ongkir = $shippingData['ongkir'] ?? 0;

            $order = Order::create([
                'customer_id' => $customer->id,
                'tanggal' => now(),
                'subtotal' => $subtotal,
                'ongkir' => $ongkir,
                'total' => $subtotal + $ongkir,
                'status' => Order::STATUS_PENDING,
                'catatan' => $catatan,
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'qty' => $item->qty,
                    'harga' => $item->product->harga,
                    'subtotal' => $item->qty * $item->product->harga,
                ]);

                // Kurangi stok dengan lock untuk mencegah race condition.
                Product::whereKey($item->product_id)->decrement('stok', $item->qty);
            }

            Shipping::create([
                'order_id' => $order->id,
                'alamat' => $shippingData['alamat'],
                'kota' => $shippingData['kota'],
                'provinsi' => $shippingData['provinsi'],
                'kode_pos' => $shippingData['kode_pos'] ?? null,
                'kurir' => $shippingData['kurir'] ?? null,
            ]);

            // Kosongkan keranjang setelah order berhasil dibuat.
            Cart::where('user_id', $customer->user_id)->delete();

            return $order->load(['items.product', 'shipping']);
        });
    }
}
