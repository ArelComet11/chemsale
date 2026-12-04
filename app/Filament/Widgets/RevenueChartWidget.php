<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ResolvesPeriodFilter;
use App\Models\Order;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class RevenueChartWidget extends ChartWidget
{
    use InteractsWithPageFilters;
    use ResolvesPeriodFilter;

    protected ?string $heading = 'Grafik Pendapatan (Rp)';

    protected static ?int $sort = 3;

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $orders = $this->applyPeriodFilter(
            Order::query()->whereIn('status', self::VALID_REVENUE_STATUSES)
        )
            ->orderBy('tanggal')
            ->get(['tanggal', 'total']);

        $periode = $this->pageFilters['periode'] ?? 'tahun_ini';
        $groupByDay = in_array($periode, ['hari_ini', '7_hari', 'bulan_ini'], true);
        $format = $groupByDay ? 'Y-m-d' : 'Y-m';
        $labelFormat = $groupByDay ? 'd M' : 'M Y';

        $grouped = $orders->groupBy(fn (Order $order): string => Carbon::parse($order->tanggal)->format($format));

        $labels = [];
        $values = [];
        foreach ($grouped as $key => $items) {
            $labels[] = Carbon::createFromFormat($format, $key)->translatedFormat($labelFormat);
            $values[] = (float) $items->sum('total');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan (Rp)',
                    'data' => $values,
                    'borderColor' => '#16B8C9',
                    'backgroundColor' => 'rgba(22, 184, 201, 0.14)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
