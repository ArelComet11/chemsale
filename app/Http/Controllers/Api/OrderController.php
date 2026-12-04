<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $customer = $request->user()->customer;

        if (! $customer) {
            return OrderResource::collection(Order::whereRaw('1 = 0')->paginate(min(max($request->integer('per_page', 10), 1), 100)));
        }

        $orders = $customer
            ->orders()
            ->with(['items.product', 'shipping', 'latestPayment'])
            ->latest('tanggal')
            ->paginate(min(max($request->integer('per_page', 10), 1), 100));

        return OrderResource::collection($orders);
    }

    public function show(Request $request, int $id)
    {
        $order = Order::with(['items.product', 'shipping', 'latestPayment'])->findOrFail($id);
        abort_unless($order->customer_id === $request->user()->customer?->id, 403);

        return new OrderResource($order);
    }
}
