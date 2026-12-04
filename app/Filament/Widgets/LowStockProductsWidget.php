<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LowStockProductsWidget extends TableWidget
{
    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->checkPermissionTo('produk.lihat', 'web') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Peringatan Produk Hampir Habis (Stok <= 10)')
            ->query(
                Product::query()
                    ->with('category')
                    ->where('stok', '<=', 10)
                    ->orderBy('stok')
            )
            ->columns([
                TextColumn::make('kode_produk')->label('SKU')->badge()->color('gray'),
                TextColumn::make('nama_produk')->label('Produk')->weight('semibold'),
                TextColumn::make('category.nama_kategori')->label('Kategori'),
                TextColumn::make('stok')
                    ->label('Sisa Stok')
                    ->formatStateUsing(fn ($state, Product $record): string => "{$state} {$record->satuan}")
                    ->badge()
                    ->color(fn (int $state): string => $state === 0 ? 'danger' : 'warning'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'aktif' ? 'success' : 'gray'),
            ])
            ->recordActions([
                Action::make('restock')
                    ->label('Kelola')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn (Product $record): string => ProductResource::getUrl('edit', ['record' => $record]))
                    ->visible(fn (): bool => auth()->user()?->checkPermissionTo('produk.kelola', 'web') ?? false),
            ]);
    }
}
