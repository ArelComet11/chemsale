<?php

namespace App\Filament\Widgets\Concerns;

use App\Models\Order;
use Carbon\Carbon;

trait ResolvesPeriodFilter
{
    public const VALID_REVENUE_STATUSES = [
        Order::STATUS_PAID,
        Order::STATUS_PACKING,
        Order::STATUS_DIKIRIM,
        Order::STATUS_SELESAI,
    ];

    /**
     * @return array{0: ?Carbon, 1: ?Carbon}
     */
    protected function resolvePeriodRange(): array
    {
        $filters = $this->pageFilters ?? [];
        $periode = $filters['periode'] ?? 'tahun_ini';

        return match ($periode) {
            'hari_ini' => [now()->startOfDay(), now()->endOfDay()],
            '7_hari' => [now()->subDays(6)->startOfDay(), now()->endOfDay()],
            'bulan_ini' => [now()->startOfMonth(), now()->endOfMonth()],
            'tahun_ini' => [now()->startOfYear(), now()->endOfYear()],
            'kustom' => [
                ! empty($filters['dari_tanggal']) ? Carbon::parse($filters['dari_tanggal'])->startOfDay() : null,
                ! empty($filters['sampai_tanggal']) ? Carbon::parse($filters['sampai_tanggal'])->endOfDay() : null,
            ],
            default => [null, null],
        };
    }

    protected function applyPeriodFilter($query, string $column = 'tanggal')
    {
        [$start, $end] = $this->resolvePeriodRange();

        return $query
            ->when($start, fn ($q) => $q->where($column, '>=', $start))
            ->when($end, fn ($q) => $q->where($column, '<=', $end));
    }
}
