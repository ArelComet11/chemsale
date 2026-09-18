<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $cards = [
            'total_produk' => Product::count(),
            'total_customer' => Customer::count(),
            'total_supplier' => Supplier::count(),
            'total_penjualan_bulan_ini' => Order::whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year)
                ->whereIn('status', ['paid', 'packing', 'dikirim', 'selesai'])
                ->count(),
            'total_pendapatan' => (float) Order::whereIn('status', ['paid', 'packing', 'dikirim', 'selesai'])->sum('total'),
            'total_order_pending' => Order::where('status', 'pending')->count(),
        ];

        // Grafik penjualan bulanan (12 bulan terakhir)
        $penjualanBulanan = Order::selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as bulan, SUM(total) as total")
            ->whereIn('status', ['paid', 'packing', 'dikirim', 'selesai'])
            ->where('tanggal', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Produk terlaris (top 5 berdasarkan total qty terjual)
        $produkTerlaris = OrderItem::select('product_id', DB::raw('SUM(qty) as total_qty'))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->with('product:id,nama_produk')
            ->take(5)
            ->get();

        // Kategori terlaris
        $kategoriTerlaris = OrderItem::join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.nama_kategori', DB::raw('SUM(order_items.qty) as total_qty'))
            ->groupBy('categories.nama_kategori')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // Customer terbanyak membeli
        $customerTerbanyak = Order::join('customers', 'orders.customer_id', '=', 'customers.id')
            ->select('customers.nama', DB::raw('COUNT(orders.id) as jumlah_order'), DB::raw('SUM(orders.total) as total_belanja'))
            ->whereIn('orders.status', ['paid', 'packing', 'dikirim', 'selesai'])
            ->groupBy('customers.id', 'customers.nama')
            ->orderByDesc('total_belanja')
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'cards', 'penjualanBulanan', 'produkTerlaris', 'kategoriTerlaris', 'customerTerbanyak'
        ));
    }
}
