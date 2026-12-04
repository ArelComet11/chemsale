<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $items = Cart::with('product')->where('user_id', $request->user()->id)->get();

        return response()->json([
            'items' => $items,
            'total' => $items->sum(fn (Cart $i) => $i->qty * $i->product->harga),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        abort_if($product->status !== 'aktif', 422, 'Produk tidak tersedia.');

        $cart = Cart::firstOrNew(['user_id' => $request->user()->id, 'product_id' => $data['product_id']]);
        $newQty = ($cart->exists ? $cart->qty : 0) + $data['qty'];
        abort_if($product->stok < $newQty, 422, 'Stok tidak mencukupi.');
        $cart->qty = $newQty;
        $cart->save();

        return response()->json($cart->load('product'), 201);
    }

    public function update(Request $request, Cart $cart)
    {
        abort_unless($cart->user_id === $request->user()->id, 403);

        $data = $request->validate(['qty' => ['required', 'integer', 'min:1']]);
        $cart->update($data);

        return response()->json($cart->load('product'));
    }

    public function destroy(Request $request, Cart $cart)
    {
        abort_unless($cart->user_id === $request->user()->id, 403);
        $cart->delete();

        return response()->json(['message' => 'Produk dihapus dari keranjang.']);
    }
}
