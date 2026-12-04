<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ResolvesPeriodFilter;
use App\Models\OrderItem;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Facades\DB;

class TopProductsChartWidget extends ChartWidget
{
    use InteractsWithPageFilters;
    use ResolvesPeriodFilter;

    protected ?string $heading = 'Produk Terlaris (Top 5 Qty Terjual)';

    protected static ?int $sort = 4;

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => [
                'legend' => ['display' => false],
            ],
        ];
    }

    protected function getData(): array
    {
        $query = OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->whereIn('orders.status', self::VALID_REVENUE_STATUSES);

        $this->applyPeriodFilter($query, 'orders.tanggal');

        $rows = $query
            ->select('products.nama_produk', DB::raw('SUM(order_items.qty) as total_qty'))
            ->groupBy('products.id', 'products.nama_produk')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Qty Terjual',
                    'data' => $rows->pluck('total_qty')->map(fn ($v) => (int) $v)->all(),
                    'backgroundColor' => '#16B8C9',
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $rows->pluck('nama_produk')->all(),
        ];
    }
}
