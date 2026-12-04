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
     * Transisi status order yang sah dari panel admin/staff.
     * Status 'paid' hanya boleh terjadi melalui verifikasi pembayaran Midtrans yang sah.
     */
    public const ALLOWED_ADMIN_TRANSITIONS = [
        Order::STATUS_PENDING => [Order::STATUS_DIBATALKAN],
        Order::STATUS_PAID => [Order::STATUS_PACKING, Order::STATUS_DIKIRIM, Order::STATUS_DIBATALKAN],
        Order::STATUS_PACKING => [Order::STATUS_DIKIRIM, Order::STATUS_DIBATALKAN],
        Order::STATUS_DIKIRIM => [Order::STATUS_SELESAI],
        Order::STATUS_SELESAI => [],
        Order::STATUS_DIBATALKAN => [],
    ];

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

            $lockedProducts = [];
            foreach ($items as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);
                if (! $product || $product->status !== 'aktif') {
                    throw ValidationException::withMessages([
                        'cart' => 'Ada produk di keranjang yang sudah tidak tersedia. Hapus produk tersebut lalu coba lagi.',
                    ]);
                }
                if ($product->stok < $item->qty) {
                    throw ValidationException::withMessages([
                        'stok' => "Stok {$product->nama_produk} tidak mencukupi (tersisa {$product->stok}).",
                    ]);
                }
                $lockedProducts[$item->product_id] = $product;
            }

            $subtotal = $items->sum(fn (Cart $item) => $item->qty * $lockedProducts[$item->product_id]->harga);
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
                $product = $lockedProducts[$item->product_id];

                $order->items()->create([
                    'product_id' => $item->product_id,
                    'qty' => $item->qty,
                    'harga' => $product->harga,
                    'subtotal' => $item->qty * $product->harga,
                ]);

                $product->decrement('stok', $item->qty);
            }

            Shipping::create([
                'order_id' => $order->id,
                'alamat' => $shippingData['alamat'],
                'kota' => $shippingData['kota'],
                'provinsi' => $shippingData['provinsi'],
                'kode_pos' => $shippingData['kode_pos'] ?? null,
                'kurir' => $shippingData['kurir'] ?? null,
            ]);

            Cart::where('user_id', $customer->user_id)->delete();

            return $order->load(['items.product', 'shipping']);
        });
    }

    /**
     * Perbarui status order oleh Admin/Staff dengan validasi transisi,
     * pengisian resi/pengiriman, dan pengembalian stok bila dibatalkan.
     */
    public function updateStatus(Order $order, string $newStatus, array $shippingData = []): Order
    {
        return DB::transaction(function () use ($order, $newStatus, $shippingData) {
            $lockedOrder = Order::lockForUpdate()->with(['items', 'shipping'])->findOrFail($order->id);

            if ($lockedOrder->status === $newStatus) {
                return $lockedOrder;
            }

            $allowed = self::ALLOWED_ADMIN_TRANSITIONS[$lockedOrder->status] ?? [];
            if (! in_array($newStatus, $allowed, true)) {
                throw ValidationException::withMessages([
                    'status' => "Transisi status pesanan dari '{$lockedOrder->status}' ke '{$newStatus}' tidak diizinkan.",
                ]);
            }

            if ($newStatus === Order::STATUS_DIBATALKAN) {
                $this->restoreStock($lockedOrder);
            }

            $lockedOrder->update(['status' => $newStatus]);

            if ($lockedOrder->shipping) {
                $shippingUpdate = [];
                if (isset($shippingData['kurir'])) {
                    $shippingUpdate['kurir'] = $shippingData['kurir'];
                }
                if (isset($shippingData['resi'])) {
                    $shippingUpdate['resi'] = $shippingData['resi'];
                }
                if ($newStatus === Order::STATUS_DIKIRIM && ! $lockedOrder->shipping->dikirim_at) {
                    $shippingUpdate['dikirim_at'] = now();
                }
                if ($newStatus === Order::STATUS_SELESAI && ! $lockedOrder->shipping->diterima_at) {
                    $shippingUpdate['diterima_at'] = now();
                }

                if ($shippingUpdate !== []) {
                    $lockedOrder->shipping->update($shippingUpdate);
                }
            }

            return $lockedOrder->fresh(['items.product', 'customer', 'shipping', 'latestPayment']);
        });
    }

    /**
     * Kembalikan stok produk saat order dibatalkan (dari status non-dibatalkan).
     * Wajib dipanggil di dalam database transaction bersama lockForUpdate() pada Order.
     */
    public function restoreStock(Order $order): void
    {
        $order->loadMissing('items');

        foreach ($order->items as $item) {
            // withTrashed: stok produk yang sudah diarsipkan (soft delete) tetap dikembalikan.
            $product = Product::withTrashed()->lockForUpdate()->find($item->product_id);
            if ($product) {
                $product->increment('stok', $item->qty);
            }
        }
    }
}
