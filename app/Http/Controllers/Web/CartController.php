<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $items = Cart::with(['product' => fn ($q) => $q->withTrashed()])
            ->where('user_id', auth()->id())
            ->get()
            // Produk yang sudah dihapus permanen tidak punya relasi — buang dari tampilan.
            ->filter(fn (Cart $item) => $item->product !== null)
            ->values();

        return view('web.cart', compact('items'));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        if ($product->status !== 'aktif') {
            return back()->with('error', 'Produk ini sedang tidak tersedia.');
        }

        $qty = max(1, (int) $request->get('qty', 1));

        $cart = Cart::firstOrNew(['user_id' => auth()->id(), 'product_id' => $product->id]);
        $newQty = ($cart->exists ? $cart->qty : 0) + $qty;

        if ($newQty > $product->stok) {
            return back()->with('error', "Stok {$product->nama_produk} tidak mencukupi (tersisa {$product->stok} {$product->satuan}).");
        }

        $cart->qty = $newQty;
        $cart->save();

        return back()->with('success', "{$product->nama_produk} ditambahkan ke keranjang.");
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === auth()->id(), 403);

        $qty = max(1, (int) $request->get('qty', 1));
        $stok = (int) $cart->product?->stok;

        if ($qty > $stok) {
            $cart->update(['qty' => max(1, $stok)]);

            return back()->with('error', "Jumlah disesuaikan dengan stok tersedia ({$stok}).");
        }

        $cart->update(['qty' => $qty]);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === auth()->id(), 403);
        $cart->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
