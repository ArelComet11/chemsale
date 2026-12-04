<?php

namespace App\Filament\Resources\PurchaseOrders\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PurchaseOrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Purchase Order')
                    ->schema([
                        TextEntry::make('nomor_po')->label('Nomor PO')->weight('bold'),
                        TextEntry::make('tanggal')->label('Tanggal')->date('d/m/Y'),
                        TextEntry::make('supplier.nama_supplier')->label('Supplier'),
                        TextEntry::make('user.name')->label('Dibuat Oleh')->placeholder('-'),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'draft' => 'gray',
                                'dipesan' => 'info',
                                'diterima' => 'success',
                                'dibatalkan' => 'danger',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                        TextEntry::make('total')
                            ->label('Total Pembelian')
                            ->money('IDR', decimalPlaces: 0)
                            ->weight('bold'),
                        TextEntry::make('catatan')
                            ->label('Catatan')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Daftar Item Produk')
                    ->schema([
                        RepeatableEntry::make('items')
                            ->label('')
                            ->schema([
                                TextEntry::make('product.nama_produk')->label('Produk')->weight('semibold'),
                                TextEntry::make('qty')
                                    ->label('Qty')
                                    ->formatStateUsing(fn ($state, $record): string => "{$state} ".($record->product?->satuan ?? '')),
                                TextEntry::make('harga')->label('Harga Beli')->money('IDR', decimalPlaces: 0),
                                TextEntry::make('subtotal')->label('Subtotal')->money('IDR', decimalPlaces: 0)->weight('bold'),
                            ])
                            ->columns(4),
                    ]),
            ]);
    }
}
