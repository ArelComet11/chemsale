<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ResolvesPeriodFilter;
use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Facades\DB;

class OrderStatusChartWidget extends ChartWidget
{
    use InteractsWithPageFilters;
    use ResolvesPeriodFilter;

    protected ?string $heading = 'Statistik Status Pesanan';

    protected static ?int $sort = 5;

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $counts = $this->applyPeriodFilter(Order::query())
            ->select('status', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $statuses = [
            Order::STATUS_PENDING => ['Pending', '#F2A93B'],
            Order::STATUS_PAID => ['Paid', '#1677B8'],
            Order::STATUS_PACKING => ['Packing', '#16B8C9'],
            Order::STATUS_DIKIRIM => ['Dikirim', '#627D98'],
            Order::STATUS_SELESAI => ['Selesai', '#16A36A'],
            Order::STATUS_DIBATALKAN => ['Dibatalkan', '#DC4C4C'],
        ];

        $labels = [];
        $data = [];
        $colors = [];

        foreach ($statuses as $key => [$label, $color]) {
            $labels[] = $label;
            $data[] = (int) ($counts[$key] ?? 0);
            $colors[] = $color;
        }

        return [
            'datasets' => [
                [
                    'data' => $data,
                    'backgroundColor' => $colors,
                    'borderWidth' => 0,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
