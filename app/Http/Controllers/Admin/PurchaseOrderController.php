<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PurchaseOrderRequest;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Services\PurchaseOrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PurchaseOrderController extends Controller
{
    public function __construct(protected PurchaseOrderService $poService) {}

    public function index(Request $request): View
    {
        $purchaseOrders = PurchaseOrder::with('supplier')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->get('status')))
            ->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('admin.purchase-order.index', compact('purchaseOrders'));
    }

    public function create(): View
    {
        $purchaseOrder = new PurchaseOrder;
        $purchaseOrder->setRelation('items', collect());

        return view('admin.purchase-order.form', [
            'purchaseOrder' => $purchaseOrder,
            'suppliers' => Supplier::orderBy('nama_supplier')->get(),
            'products' => Product::orderBy('nama_produk')->get(),
        ]);
    }

    public function store(PurchaseOrderRequest $request): RedirectResponse
    {
        $po = $this->poService->create($request->validated());

        return redirect()->route('admin.purchase-order.index')->with('success', "PO {$po->nomor_po} berhasil dibuat.");
    }

    public function edit(PurchaseOrder $purchaseOrder): View
    {
        $purchaseOrder->load('items.product');

        return view('admin.purchase-order.form', [
            'purchaseOrder' => $purchaseOrder,
            'suppliers' => Supplier::orderBy('nama_supplier')->get(),
            'products' => Product::orderBy('nama_produk')->get(),
        ]);
    }

    public function update(PurchaseOrderRequest $request, PurchaseOrder $purchaseOrder): RedirectResponse
    {
        $this->poService->update($purchaseOrder, $request->validated());

        return redirect()->route('admin.purchase-order.index')->with('success', 'PO berhasil diperbarui.');
    }

    public function destroy(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        if ($purchaseOrder->status === 'diterima') {
            return back()->with('error', 'PO yang sudah diterima tidak bisa dihapus (stok sudah masuk).');
        }

        $purchaseOrder->delete();

        return back()->with('success', 'PO berhasil dihapus.');
    }

    /**
     * Update status PO (draft -> dipesan -> diterima / dibatalkan) dari tombol di halaman index.
     */
    public function updateStatus(Request $request, PurchaseOrder $purchaseOrder): RedirectResponse
    {
        $request->validate(['status' => ['required', 'in:draft,dipesan,diterima,dibatalkan']]);

        $this->poService->updateStatus($purchaseOrder, $request->get('status'));

        return back()->with('success', 'Status PO diperbarui.');
    }

    public function cetak(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['items.product', 'supplier', 'user']);

        return Pdf::loadView('admin.purchase-order.cetak', compact('purchaseOrder'))
            ->download("PO-{$purchaseOrder->id}.pdf");
    }
}
