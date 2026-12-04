<?php

namespace App\Filament\Resources\Payments\Tables;

use App\Models\Payment;
use App\Services\MidtransService;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('order.customer'))
            ->columns([
                TextColumn::make('order.invoice')
                    ->label('Invoice')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('order.customer.nama')
                    ->label('Customer')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('transaction_id')
                    ->label('ID Transaksi Midtrans')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('midtrans_order_id')
                    ->label('Midtrans Order ID')
                    ->searchable()
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('gross_amount')
                    ->label('Nominal')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable(),
                TextColumn::make('payment_type')
                    ->label('Metode')
                    ->placeholder('-'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'settlement', 'capture' => 'success',
                        'pending' => 'warning',
                        'deny', 'cancel', 'expire', 'failure' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('paid_at')
                    ->label('Waktu Bayar')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Pembayaran')
                    ->options([
                        'pending' => 'Pending',
                        'settlement' => 'Settlement',
                        'capture' => 'Capture',
                        'deny' => 'Deny',
                        'cancel' => 'Cancel',
                        'expire' => 'Expire',
                        'failure' => 'Failure',
                        'refund' => 'Refund',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                self::makeSyncAction(),
            ]);
    }

    public static function makeSyncAction(): Action
    {
        return Action::make('syncMidtrans')
            ->label('Verifikasi ke Midtrans')
            ->icon('heroicon-o-arrow-path-rounded-square')
            ->color('info')
            ->visible(fn (Payment $record): bool => ! empty($record->midtrans_order_id)
                && $record->status === Payment::STATUS_PENDING
                && (auth()->user()?->can('transaksi.kelola') ?? false))
            ->requiresConfirmation()
            ->modalDescription('Status pembayaran akan disinkronkan langsung dari API Midtrans.')
            ->action(function (Payment $record): void {
                if (! $record->order) {
                    return;
                }

                $order = app(MidtransService::class)->syncStatus($record->order);

                Notification::make()
                    ->info()
                    ->title('Sinkronisasi Midtrans selesai')
                    ->body('Status pembayaran: '.($order->latestPayment?->status ?? '-'))
                    ->send();
            });
    }
}
