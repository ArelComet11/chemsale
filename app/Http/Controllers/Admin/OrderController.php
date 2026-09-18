<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::with('customer')
            ->status($request->get('status'))
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where('invoice', 'like', '%'.$request->get('q').'%')
                    ->orWhereHas('customer', fn ($c) => $c->where('nama', 'like', '%'.$request->get('q').'%'));
            })
            ->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('admin.transaksi.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['items.product', 'customer', 'payments' => fn ($q) => $q->latest(), 'shipping']);

        return view('admin.transaksi.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate(['status' => ['required', 'in:pending,paid,packing,dikirim,selesai,dibatalkan']]);
        $order->update(['status' => $request->get('status')]);

        return back()->with('success', 'Status transaksi diperbarui.');
    }

    public function cetakInvoice(Order $order)
    {
        $order->load(['items.product', 'customer', 'shipping', 'latestPayment']);

        return Pdf::loadView('admin.transaksi.invoice', compact('order'))
            ->download("Invoice-{$order->invoice}.pdf");
    }
}
