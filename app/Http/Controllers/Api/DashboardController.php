<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Format response mengikuti spesifikasi:
     * { penjualan_bulan_ini, pendapatan, produk_terjual, produk_terlaris:[], grafik:[] }
     */
    public function index()
    {
        $penjualanBulanIni = Order::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->whereIn('status', ['paid', 'packing', 'dikirim', 'selesai'])
            ->count();

        $pendapatan = (float) Order::whereIn('status', ['paid', 'packing', 'dikirim', 'selesai'])->sum('total');

        $produkTerjual = (int) OrderItem::sum('qty');

        $produkTerlaris = OrderItem::select('product_id', DB::raw('SUM(qty) as total_qty'))
            ->with('product:id,nama_produk')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get()
            ->map(fn ($item) => [
                'product_id' => $item->product_id,
                'nama_produk' => $item->product?->nama_produk,
                'total_terjual' => (int) $item->total_qty,
            ]);

        $monthExpr = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', tanggal)"
            : "DATE_FORMAT(tanggal, '%Y-%m')";

        $grafik = Order::selectRaw("{$monthExpr} as bulan, SUM(total) as total")
            ->whereIn('status', ['paid', 'packing', 'dikirim', 'selesai'])
            ->where('tanggal', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        return response()->json([
            'penjualan_bulan_ini' => $penjualanBulanIni,
            'pendapatan' => $pendapatan,
            'produk_terjual' => $produkTerjual,
            'produk_terlaris' => $produkTerlaris,
            'grafik' => $grafik,
        ]);
    }
}
