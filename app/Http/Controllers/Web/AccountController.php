<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

/**
 * Dashboard pelanggan: ringkasan pesanan, transaksi, profil & alamat.
 * Hanya membaca data milik customer yang sedang login.
 */
class AccountController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $customer = $user->customer;

        $counts = collect([
            Order::STATUS_PENDING => 0,
            Order::STATUS_PAID => 0,
            Order::STATUS_PACKING => 0,
            Order::STATUS_DIKIRIM => 0,
            Order::STATUS_SELESAI => 0,
            Order::STATUS_DIBATALKAN => 0,
        ]);
        $totalBelanja = 0.0;
        $recentOrders = collect();

        if ($customer) {
            $counts = $counts->merge(
                $customer->orders()
                    ->selectRaw('status, COUNT(*) as jumlah')
                    ->groupBy('status')
                    ->pluck('jumlah', 'status')
                    ->map(fn ($n) => (int) $n)
            );

            $totalBelanja = (float) $customer->orders()
                ->whereIn('status', [Order::STATUS_PAID, Order::STATUS_PACKING, Order::STATUS_DIKIRIM, Order::STATUS_SELESAI])
                ->sum('total');

            $recentOrders = $customer->orders()
                ->withCount('items')
                ->latest('tanggal')
                ->take(5)
                ->get();
        }

        $summary = [
            'total' => $counts->sum(),
            'menunggu' => $counts[Order::STATUS_PENDING],
            'diproses' => $counts[Order::STATUS_PAID] + $counts[Order::STATUS_PACKING] + $counts[Order::STATUS_DIKIRIM],
            'selesai' => $counts[Order::STATUS_SELESAI],
        ];

        return view('web.akun', compact('user', 'customer', 'summary', 'totalBelanja', 'recentOrders'));
    }
}
