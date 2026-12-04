<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Models\Payment;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Pembayaran Midtrans')
                    ->schema([
                        TextEntry::make('order.invoice')->label('Nomor Invoice')->weight('bold'),
                        TextEntry::make('order.customer.nama')->label('Customer'),
                        TextEntry::make('midtrans_order_id')->label('Midtrans Order ID')->placeholder('-'),
                        TextEntry::make('transaction_id')->label('ID Transaksi Midtrans')->placeholder('-'),
                        TextEntry::make('payment_type')->label('Metode Pembayaran')->placeholder('-'),
                        TextEntry::make('gross_amount')->label('Nominal Pembayaran')->money('IDR', decimalPlaces: 0)->weight('bold'),
                        TextEntry::make('status')
                            ->label('Status Pembayaran')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'settlement', 'capture' => 'success',
                                'pending' => 'warning',
                                'deny', 'cancel', 'expire', 'failure' => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('paid_at')->label('Waktu Pembayaran')->dateTime('d/m/Y H:i')->placeholder('-'),
                        TextEntry::make('pdf_url')
                            ->label('Bukti Pembayaran')
                            ->url(fn (?string $state): ?string => $state, shouldOpenInNewTab: true)
                            ->placeholder('-'),
                    ])
                    ->columns(2),

                Section::make('Payload Webhook / Respons Midtrans')
                    ->collapsed()
                    ->schema([
                        TextEntry::make('raw_response')
                            ->label('Raw JSON')
                            ->state(fn (Payment $record): string => $record->raw_response
                                ? json_encode($record->raw_response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
                                : 'Belum ada callback/respons tersimpan.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
