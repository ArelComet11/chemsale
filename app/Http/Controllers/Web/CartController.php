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
        $items = Cart::with('product')->where('user_id', auth()->id())->get();

        return view('web.cart', compact('items'));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $qty = max(1, (int) $request->get('qty', 1));

        $cart = Cart::firstOrNew(['user_id' => auth()->id(), 'product_id' => $product->id]);
        $cart->qty = ($cart->exists ? $cart->qty : 0) + $qty;
        $cart->save();

        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === auth()->id(), 403);
        $cart->update(['qty' => max(1, (int) $request->get('qty', 1))]);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === auth()->id(), 403);
        $cart->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
