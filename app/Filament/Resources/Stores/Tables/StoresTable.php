<?php

namespace App\Filament\Resources\Stores\Tables;

use App\Models\Store;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class StoresTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_toko')
                    ->label('Nama Toko')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('kota')
                    ->label('Kota')
                    ->formatStateUsing(fn (string $state, Store $record): string => "{$state}, {$record->provinsi}")
                    ->searchable(),
                TextColumn::make('telepon')
                    ->label('Telepon')
                    ->placeholder('-'),
                TextColumn::make('jam_operasional')
                    ->label('Jam Operasional')
                    ->placeholder('-'),
                TextColumn::make('latitude')
                    ->label('Koordinat')
                    ->formatStateUsing(fn ($state, Store $record): string => "{$record->latitude}, {$record->longitude}"),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->defaultSort('nama_toko')
            ->filters([
                TernaryFilter::make('is_active')->label('Status Aktif'),
            ])
            ->recordActions([
                Action::make('maps')
                    ->label('Peta')
                    ->icon('heroicon-o-map-pin')
                    ->color('gray')
                    ->url(fn (Store $record): string => $record->mapsDirectionUrl(), shouldOpenInNewTab: true),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
