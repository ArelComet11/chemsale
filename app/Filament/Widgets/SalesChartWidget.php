<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ResolvesPeriodFilter;
use App\Models\Order;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class SalesChartWidget extends ChartWidget
{
    use InteractsWithPageFilters;
    use ResolvesPeriodFilter;

    protected ?string $heading = 'Grafik Penjualan (Jumlah Transaksi Valid)';

    protected static ?int $sort = 2;

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $orders = $this->applyPeriodFilter(
            Order::query()->whereIn('status', self::VALID_REVENUE_STATUSES)
        )
            ->orderBy('tanggal')
            ->get(['tanggal']);

        $periode = $this->pageFilters['periode'] ?? 'tahun_ini';
        $groupByDay = in_array($periode, ['hari_ini', '7_hari', 'bulan_ini'], true);
        $format = $groupByDay ? 'Y-m-d' : 'Y-m';
        $labelFormat = $groupByDay ? 'd M' : 'M Y';

        $grouped = $orders->groupBy(fn (Order $order): string => Carbon::parse($order->tanggal)->format($format));

        $labels = [];
        $values = [];
        foreach ($grouped as $key => $items) {
            $labels[] = Carbon::createFromFormat($format, $key)->translatedFormat($labelFormat);
            $values[] = $items->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Transaksi',
                    'data' => $values,
                    'backgroundColor' => '#1677B8',
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
