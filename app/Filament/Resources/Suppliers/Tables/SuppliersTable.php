<?php

namespace App\Filament\Resources\Suppliers\Tables;

use App\Models\Supplier;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class SuppliersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_supplier')
                    ->label('Nama Supplier')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('telepon')
                    ->label('Telepon')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('kota')
                    ->label('Kota')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('provinsi')
                    ->label('Provinsi')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('purchase_orders_count')
                    ->label('Total PO')
                    ->counts('purchaseOrders')
                    ->badge()
                    ->color('info')
                    ->sortable(),
            ])
            ->defaultSort('nama_supplier')
            ->filters([
                SelectFilter::make('kota')
                    ->label('Kota')
                    ->options(fn (): array => Supplier::query()
                        ->whereNotNull('kota')
                        ->distinct()
                        ->orderBy('kota')
                        ->pluck('kota', 'kota')
                        ->all()),
                SelectFilter::make('provinsi')
                    ->label('Provinsi')
                    ->options(fn (): array => Supplier::query()
                        ->whereNotNull('provinsi')
                        ->distinct()
                        ->orderBy('provinsi')
                        ->pluck('provinsi', 'provinsi')
                        ->all()),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->before(function (DeleteAction $action, Supplier $record): void {
                        if ($record->purchaseOrders()->exists()) {
                            Notification::make()
                                ->danger()
                                ->title('Supplier tidak bisa dihapus')
                                ->body('Supplier ini sudah memiliki riwayat Purchase Order.')
                                ->send();
                            $action->cancel();
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(function (DeleteBulkAction $action, Collection $records): void {
                            if ($records->contains(fn (Supplier $s) => $s->purchaseOrders()->exists())) {
                                Notification::make()
                                    ->danger()
                                    ->title('Sebagian supplier memiliki riwayat PO')
                                    ->body('Hanya supplier tanpa PO yang dapat dihapus.')
                                    ->send();
                                $action->cancel();
                            }
                        }),
                ]),
            ]);
    }
}
