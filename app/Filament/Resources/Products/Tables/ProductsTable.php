<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('category'))
            ->columns([
                ImageColumn::make('gambar')
                    ->label('Gambar')
                    ->getStateUsing(fn (Product $record): string => $record->gambarUrl())
                    ->square(),
                TextColumn::make('kode_produk')
                    ->label('SKU / Kode')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),
                TextColumn::make('nama_produk')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('category.nama_kategori')
                    ->label('Kategori')
                    ->sortable(),
                TextColumn::make('harga')
                    ->label('Harga')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable(),
                TextColumn::make('stok')
                    ->label('Stok')
                    ->formatStateUsing(fn ($state, Product $record): string => "{$state} {$record->satuan}")
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state === 0 => 'danger',
                        $state <= 10 => 'warning',
                        default => 'success',
                    })
                    ->sortable(),
                IconColumn::make('is_populer')
                    ->label('Populer')
                    ->boolean()
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'aktif' ? 'success' : 'gray')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'nama_kategori')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'aktif' => 'Aktif',
                        'nonaktif' => 'Nonaktif',
                    ]),
                SelectFilter::make('level_stok')
                    ->label('Kondisi Stok')
                    ->options([
                        'habis' => 'Stok Habis (0)',
                        'menipis' => 'Stok Menipis (1 - 10)',
                        'aman' => 'Stok Aman (> 10)',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'habis' => $query->where('stok', '<=', 0),
                            'menipis' => $query->whereBetween('stok', [1, 10]),
                            'aman' => $query->where('stok', '>', 10),
                            default => $query,
                        };
                    }),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('toggleStatus')
                    ->label(fn (Product $record): string => $record->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan')
                    ->icon('heroicon-o-power')
                    ->color(fn (Product $record): string => $record->status === 'aktif' ? 'warning' : 'success')
                    ->requiresConfirmation()
                    ->authorize(fn (Product $record): bool => auth()->user()?->can('update', $record) ?? false)
                    ->action(function (Product $record): void {
                        $next = $record->status === 'aktif' ? 'nonaktif' : 'aktif';
                        $record->update(['status' => $next]);
                        Notification::make()
                            ->success()
                            ->title("Produk diubah menjadi {$next}.")
                            ->send();
                    }),
                DeleteAction::make()
                    ->label('Arsipkan'),
                RestoreAction::make(),
                ForceDeleteAction::make()
                    ->before(function (ForceDeleteAction $action, Product $record): void {
                        if ($record->orderItems()->exists() || $record->purchaseItems()->exists()) {
                            Notification::make()
                                ->danger()
                                ->title('Produk memiliki riwayat transaksi')
                                ->body('Produk tidak boleh dihapus permanen agar histori order/PO tetap utuh. Gunakan Arsipkan atau Nonaktifkan.')
                                ->send();
                            $action->cancel();
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Arsipkan Terpilih'),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
