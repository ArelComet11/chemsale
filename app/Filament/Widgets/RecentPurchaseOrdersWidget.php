<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\PurchaseOrders\PurchaseOrderResource;
use App\Filament\Widgets\Concerns\ResolvesPeriodFilter;
use App\Models\PurchaseOrder;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget;

class RecentPurchaseOrdersWidget extends TableWidget
{
    use InteractsWithPageFilters;
    use ResolvesPeriodFilter;

    protected static ?int $sort = 8;

    public static function canView(): bool
    {
        return auth()->user()?->checkPermissionTo('purchase_order.lihat', 'web') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Aktivitas Pembelian Barang (PO)')
            ->query(fn () => $this->applyPeriodFilter(
                PurchaseOrder::query()->with('supplier')->latest('tanggal')
            ))
            ->defaultPaginationPageOption(5)
            ->columns([
                TextColumn::make('nomor_po')->label('Nomor PO')->weight('semibold'),
                TextColumn::make('supplier.nama_supplier')->label('Supplier'),
                TextColumn::make('tanggal')->label('Tanggal')->date('d/m/Y'),
                TextColumn::make('total')->label('Total')->money('IDR', decimalPlaces: 0),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'dipesan' => 'info',
                        'diterima' => 'success',
                        'dibatalkan' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->recordActions([
                Action::make('lihat')
                    ->label('Detail')
                    ->icon('heroicon-o-eye')
                    ->url(fn (PurchaseOrder $record): string => PurchaseOrderResource::getUrl('view', ['record' => $record])),
            ]);
    }
}
