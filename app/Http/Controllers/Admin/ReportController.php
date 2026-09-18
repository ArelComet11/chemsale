<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ReportExport;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller implements HasMiddleware
{
    /**
     * Laporan Penjualan berisi data finansial — seluruh controller ini
     * (index, export PDF, export Excel) khusus untuk yang punya permission
     * 'laporan.lihat' (hanya role admin, lihat RoleSeeder.php).
     * Staff Gudang yang maksa akses /admin/laporan akan langsung kena 403.
     */
    public static function middleware(): array
    {
        return [
            new Middleware('permission:laporan.lihat'),
        ];
    }
    public function index(Request $request): View
    {
        $orders = $this->filteredQuery($request)->paginate(15)->withQueryString();
        $customers = Customer::orderBy('nama')->get();

        $summary = [
            'total_transaksi' => (clone $this->filteredQuery($request))->count(),
            'total_pendapatan' => (clone $this->filteredQuery($request))->sum('total'),
        ];

        return view('admin.laporan.index', compact('orders', 'customers', 'summary'));
    }

    protected function filteredQuery(Request $request)
    {
        return Order::with(['customer', 'items.product', 'latestPayment'])
            ->when($request->filled('tanggal'), fn ($q) => $q->whereDate('tanggal', $request->get('tanggal')))
            ->when($request->filled('bulan'), fn ($q) => $q->whereMonth('tanggal', $request->get('bulan')))
            ->when($request->filled('tahun'), fn ($q) => $q->whereYear('tanggal', $request->get('tahun')))
            ->when($request->filled('customer_id'), fn ($q) => $q->where('customer_id', $request->get('customer_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->get('status')))
            ->latest('tanggal');
    }

    protected function filters(Request $request): array
    {
        return $request->only(['tanggal', 'bulan', 'tahun', 'customer_id', 'status']);
    }

    public function exportPdf(Request $request)
    {
        $orders = $this->filteredQuery($request)->get();

        return Pdf::loadView('admin.laporan.export-pdf', compact('orders'))
            ->download('laporan-penjualan-'.now()->format('Ymd-His').'.pdf');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new ReportExport($this->filters($request)), 'laporan-penjualan-'.now()->format('Ymd-His').'.xlsx');
    }
}
