<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Transaksi')
                    ->schema([
                        TextEntry::make('invoice')->label('Nomor Invoice')->weight('bold'),
                        TextEntry::make('tanggal')->label('Tanggal')->dateTime('d/m/Y H:i'),
                        TextEntry::make('status')
                            ->label('Status Pesanan')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'pending' => 'gray',
                                'paid' => 'info',
                                'packing' => 'warning',
                                'dikirim' => 'primary',
                                'selesai' => 'success',
                                'dibatalkan' => 'danger',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                        TextEntry::make('latestPayment.status')
                            ->label('Status Pembayaran')
                            ->badge()
                            ->color(fn (?string $state): string => match ($state) {
                                'settlement', 'capture' => 'success',
                                'pending' => 'warning',
                                'deny', 'cancel', 'expire', 'failure' => 'danger',
                                default => 'gray',
                            })
                            ->placeholder('Belum ada'),
                        TextEntry::make('subtotal')->label('Subtotal')->money('IDR', decimalPlaces: 0),
                        TextEntry::make('ongkir')->label('Ongkos Kirim')->money('IDR', decimalPlaces: 0),
                        TextEntry::make('total')->label('Total Tagihan')->money('IDR', decimalPlaces: 0)->weight('bold'),
                        TextEntry::make('catatan')->label('Catatan')->placeholder('-')->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Informasi Customer & Pengiriman')
                    ->schema([
                        TextEntry::make('customer.nama')->label('Nama Customer')->weight('semibold'),
                        TextEntry::make('customer.telepon')->label('Telepon')->placeholder('-'),
                        TextEntry::make('customer.email')->label('Email')->placeholder('-'),
                        TextEntry::make('shipping.kurir')->label('Kurir')->placeholder('-'),
                        TextEntry::make('shipping.resi')->label('Nomor Resi')->placeholder('-'),
                        TextEntry::make('shipping.dikirim_at')->label('Waktu Dikirim')->dateTime('d/m/Y H:i')->placeholder('-'),
                        TextEntry::make('shipping.diterima_at')->label('Waktu Diterima')->dateTime('d/m/Y H:i')->placeholder('-'),
                        TextEntry::make('shipping.alamat')
                            ->label('Alamat Pengiriman')
                            ->formatStateUsing(fn ($state, $record): string => trim(implode(', ', array_filter([
                                $record->shipping?->alamat,
                                $record->shipping?->kota,
                                $record->shipping?->provinsi,
                                $record->shipping?->kode_pos,
                            ]))) ?: '-')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Daftar Produk')
                    ->schema([
                        RepeatableEntry::make('items')
                            ->label('')
                            ->schema([
                                TextEntry::make('product.nama_produk')->label('Produk')->weight('semibold'),
                                TextEntry::make('qty')->label('Qty'),
                                TextEntry::make('harga')->label('Harga Satuan')->money('IDR', decimalPlaces: 0),
                                TextEntry::make('subtotal')->label('Subtotal')->money('IDR', decimalPlaces: 0)->weight('bold'),
                            ])
                            ->columns(4),
                    ]),
            ]);
    }
}
