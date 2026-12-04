<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ResolvesPeriodFilter;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Supplier;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends StatsOverviewWidget
{
    use InteractsWithPageFilters;
    use ResolvesPeriodFilter;

    protected static ?int $sort = 1;

    protected function getColumns(): int|array|null
    {
        return ['default' => 1, 'sm' => 2, 'xl' => 4];
    }

    protected function getStats(): array
    {
        $validOrders = $this->applyPeriodFilter(
            Order::query()->whereIn('status', self::VALID_REVENUE_STATUSES)
        );

        $totalPendapatan = (float) (clone $validOrders)->sum('total');
        $totalTransaksiValid = (clone $validOrders)->count();
        $totalSemuaTransaksi = $this->applyPeriodFilter(Order::query())->count();
        $totalPending = $this->applyPeriodFilter(
            Order::query()->where('status', Order::STATUS_PENDING)
        )->count();
        $totalSelesai = $this->applyPeriodFilter(
            Order::query()->where('status', Order::STATUS_SELESAI)
        )->count();
        $totalDiproses = $this->applyPeriodFilter(
            Order::query()->whereIn('status', [Order::STATUS_PAID, Order::STATUS_PACKING, Order::STATUS_DIKIRIM])
        )->count();

        $totalProduk = Product::query()->count();
        $produkAktif = Product::query()->where('status', 'aktif')->count();
        $produkHampirHabis = Product::query()->where('stok', '<=', 10)->count();
        $totalCustomer = Customer::query()->count();
        $totalSupplier = Supplier::query()->count();

        return [
            Stat::make('Total Pendapatan', 'Rp '.number_format($totalPendapatan, 0, ',', '.'))
                ->description("{$totalTransaksiValid} transaksi dibayar (tanpa pending/batal)")
                ->color('success')
                ->icon('heroicon-o-banknotes'),

            Stat::make('Total Transaksi', (string) $totalTransaksiValid)
                ->description("Total semua order: {$totalSemuaTransaksi} ({$totalPending} pending)")
                ->color('primary')
                ->icon('heroicon-o-shopping-bag'),

            Stat::make('Pesanan Pending', (string) $totalPending)
                ->description('Menunggu pembayaran pelanggan')
                ->color($totalPending > 0 ? 'warning' : 'gray')
                ->icon('heroicon-o-clock'),

            Stat::make('Pesanan Selesai', (string) $totalSelesai)
                ->description("{$totalDiproses} pesanan sedang diproses/dikirim")
                ->color('success')
                ->icon('heroicon-o-check-badge'),

            Stat::make('Total Produk', (string) $totalProduk)
                ->description("{$produkAktif} produk berstatus aktif")
                ->color('info')
                ->icon('heroicon-o-cube'),

            Stat::make('Total Pelanggan', (string) $totalCustomer)
                ->description('Customer terdaftar & walk-in')
                ->color('success')
                ->icon('heroicon-o-users'),

            Stat::make('Total Supplier', (string) $totalSupplier)
                ->description('Pemasok bahan kimia aktif')
                ->color('info')
                ->icon('heroicon-o-truck'),

            Stat::make('Produk Hampir Habis', (string) $produkHampirHabis)
                ->description('Produk dengan stok <= 10')
                ->color($produkHampirHabis > 0 ? 'danger' : 'success')
                ->icon('heroicon-o-exclamation-triangle'),
        ];
    }
}
