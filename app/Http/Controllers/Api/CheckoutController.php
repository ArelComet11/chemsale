<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(protected OrderService $orderService) {}

    public function store(Request $request)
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

        $customer = $request->user()->customer;
        abort_unless($customer, 422, 'Data customer tidak ditemukan.');

        $order = $this->orderService->checkout($customer, $data, $data['catatan'] ?? null);

        return new OrderResource($order);
    }
}
