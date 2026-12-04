<?php

namespace App\Filament\Resources\Categories\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsRelationManager extends RelationManager
{
    protected static string $relationship = 'products';

    protected static ?string $title = 'Daftar Produk';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nama_produk')
            ->columns([
                ImageColumn::make('gambar')
                    ->label('Gambar')
                    ->getStateUsing(fn ($record) => $record->gambarUrl())
                    ->circular(),
                TextColumn::make('kode_produk')
                    ->label('SKU / Kode')
                    ->searchable()
                    ->badge(),
                TextColumn::make('nama_produk')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('harga')
                    ->label('Harga')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable(),
                TextColumn::make('stok')
                    ->label('Stok')
                    ->formatStateUsing(fn ($state, $record) => "{$state} {$record->satuan}")
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'aktif' ? 'success' : 'gray'),
            ]);
    }
}
