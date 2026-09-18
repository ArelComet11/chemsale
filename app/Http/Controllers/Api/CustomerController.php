<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        return response()->json(
            Customer::withCount('orders')->latest()->paginate(15)
        );
    }

    public function show(int $id)
    {
        $customer = Customer::with(['orders.items.product', 'orders.payments'])->findOrFail($id);

        return response()->json($customer);
    }
}
