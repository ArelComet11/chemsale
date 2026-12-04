<?php

namespace App\Filament\Resources\PurchaseOrders\Schemas;

use App\Models\Product;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class PurchaseOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Purchase Order')
                    ->schema([
                        Select::make('supplier_id')
                            ->label('Supplier')
                            ->relationship('supplier', 'nama_supplier')
                            ->searchable()
                            ->preload()
                            ->required(),
                        DatePicker::make('tanggal')
                            ->label('Tanggal PO')
                            ->default(now())
                            ->required(),
                        Textarea::make('catatan')
                            ->label('Catatan')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Item Produk Pembelian')
                    ->schema([
                        Repeater::make('items')
                            ->label('Daftar Produk')
                            ->schema([
                                Select::make('product_id')
                                    ->label('Produk')
                                    ->options(fn (): array => Product::query()->orderBy('nama_produk')->pluck('nama_produk', 'id')->all())
                                    ->searchable()
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function ($state, Set $set, Get $get): void {
                                        if ($state && ((float) $get('harga') <= 0)) {
                                            $harga = Product::whereKey($state)->value('harga') ?? 0;
                                            $set('harga', (float) $harga);
                                        }
                                    })
                                    ->columnSpan(4),
                                TextInput::make('qty')
                                    ->label('Qty')
                                    ->numeric()
                                    ->integer()
                                    ->minValue(1)
                                    ->default(1)
                                    ->required()
                                    ->live(onBlur: true)
                                    ->columnSpan(2),
                                TextInput::make('harga')
                                    ->label('Harga Beli (Rp)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->prefix('Rp')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->columnSpan(3),
                                Placeholder::make('subtotal_preview')
                                    ->label('Subtotal')
                                    ->content(fn (Get $get): string => 'Rp '.number_format(
                                        ((int) ($get('qty') ?? 0)) * ((float) ($get('harga') ?? 0)),
                                        0,
                                        ',',
                                        '.'
                                    ))
                                    ->columnSpan(3),
                            ])
                            ->columns(12)
                            ->minItems(1)
                            ->defaultItems(1)
                            ->addActionLabel('Tambah Produk')
                            ->reorderable(false),
                        Placeholder::make('grand_total_preview')
                            ->label('Estimasi Total Pembelian')
                            ->content(function (Get $get): string {
                                $total = collect($get('items') ?? [])->sum(
                                    fn (array $item): float => ((int) ($item['qty'] ?? 0)) * ((float) ($item['harga'] ?? 0))
                                );

                                return 'Rp '.number_format($total, 0, ',', '.');
                            }),
                    ]),
            ]);
    }
}
