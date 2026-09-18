<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = Customer::withCount('orders')
            ->when($request->filled('q'), fn ($q) => $q->where('nama', 'like', '%'.$request->get('q').'%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.customer.index', compact('customers'));
    }

    public function show(Customer $customer): View
    {
        $customer->load(['orders' => fn ($q) => $q->latest('tanggal'), 'orders.items.product', 'orders.payments', 'orders.shipping']);

        return view('admin.customer.show', compact('customer'));
    }
}
