<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\AdminStatsOverview;
use App\Filament\Widgets\LowStockProductsWidget;
use App\Filament\Widgets\OrderStatusChartWidget;
use App\Filament\Widgets\RecentOrdersWidget;
use App\Filament\Widgets\RecentPurchaseOrdersWidget;
use App\Filament\Widgets\RevenueChartWidget;
use App\Filament\Widgets\SalesChartWidget;
use App\Filament\Widgets\TopProductsChartWidget;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    protected static ?string $title = 'Dashboard MOLECORA';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null
            && $user->is_active
            && in_array($user->role, ['admin', 'staff'], true)
            && $user->checkPermissionTo('dashboard.lihat', 'web');
    }

    public function filtersForm(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Filter Periode Dashboard')
                    ->schema([
                        Select::make('periode')
                            ->label('Periode')
                            ->options([
                                'hari_ini' => 'Hari Ini',
                                '7_hari' => '7 Hari Terakhir',
                                'bulan_ini' => 'Bulan Ini',
                                'tahun_ini' => 'Tahun Ini',
                                'semua' => 'Semua Waktu',
                                'kustom' => 'Rentang Tanggal Kustom',
                            ])
                            ->default('tahun_ini')
                            ->live(),
                        DatePicker::make('dari_tanggal')
                            ->label('Dari Tanggal')
                            ->visible(fn (Get $get): bool => $get('periode') === 'kustom')
                            ->live(),
                        DatePicker::make('sampai_tanggal')
                            ->label('Sampai Tanggal')
                            ->visible(fn (Get $get): bool => $get('periode') === 'kustom')
                            ->live(),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }

    public function getColumns(): int|array
    {
        return 2;
    }

    public function getWidgets(): array
    {
        return [
            AdminStatsOverview::class,
            SalesChartWidget::class,
            RevenueChartWidget::class,
            TopProductsChartWidget::class,
            OrderStatusChartWidget::class,
            LowStockProductsWidget::class,
            RecentOrdersWidget::class,
            RecentPurchaseOrdersWidget::class,
        ];
    }
}
