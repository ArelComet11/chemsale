<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'payments';

    protected static ?string $title = 'Riwayat Pembayaran Midtrans';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('midtrans_order_id')
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('midtrans_order_id')
                    ->label('Midtrans Order ID')
                    ->placeholder('-'),
                TextColumn::make('transaction_id')
                    ->label('Transaction ID')
                    ->placeholder('-'),
                TextColumn::make('payment_type')
                    ->label('Metode')
                    ->placeholder('-'),
                TextColumn::make('gross_amount')
                    ->label('Nominal')
                    ->money('IDR', decimalPlaces: 0),
                TextColumn::make('status')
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
                    ->placeholder('-'),
            ]);
    }
}
