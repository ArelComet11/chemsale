<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Widgets\Concerns\ResolvesPeriodFilter;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget;

class RecentOrdersWidget extends TableWidget
{
    use InteractsWithPageFilters;
    use ResolvesPeriodFilter;

    protected static ?int $sort = 7;

    public static function canView(): bool
    {
        return auth()->user()?->checkPermissionTo('transaksi.lihat', 'web') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Transaksi Terbaru')
            ->query(fn () => $this->applyPeriodFilter(
                Order::query()->with(['customer', 'latestPayment'])->latest('tanggal')
            ))
            ->defaultPaginationPageOption(5)
            ->columns([
                TextColumn::make('invoice')->label('Invoice')->weight('semibold'),
                TextColumn::make('customer.nama')->label('Customer'),
                TextColumn::make('tanggal')->label('Tanggal')->dateTime('d/m/Y H:i'),
                TextColumn::make('total')->label('Total')->money('IDR', decimalPlaces: 0),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'paid' => 'info',
                        'packing' => 'warning',
                        'dikirim' => 'primary',
                        'selesai' => 'success',
                        'dibatalkan' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->recordActions([
                Action::make('lihat')
                    ->label('Detail')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Order $record): string => OrderResource::getUrl('view', ['record' => $record])),
            ]);
    }
}
