<?php

namespace App\Filament\Resources\Customers\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CustomersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->with('user')
                ->withCount('orders')
                ->withSum(['orders as valid_total_belanja' => fn (Builder $q) => $q->whereIn('status', ['paid', 'packing', 'dikirim', 'selesai'])], 'total'))
            ->columns([
                TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('telepon')
                    ->label('Telepon')
                    ->searchable()
                    ->placeholder('-'),
                IconColumn::make('user.is_active')
                    ->label('Akun Aktif')
                    ->boolean()
                    ->placeholder('-'),
                TextColumn::make('orders_count')
                    ->label('Jumlah Order')
                    ->badge()
                    ->color('primary')
                    ->sortable(),
                TextColumn::make('valid_total_belanja')
                    ->label('Total Belanja')
                    ->money('IDR', decimalPlaces: 0)
                    ->default(0)
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Bergabung')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('akun')
                    ->label('Status Akun')
                    ->options([
                        'aktif' => 'Akun Aktif',
                        'nonaktif' => 'Akun Nonaktif',
                        'walkin' => 'Tanpa Akun Login',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'aktif' => $query->whereHas('user', fn (Builder $u) => $u->where('is_active', true)),
                            'nonaktif' => $query->whereHas('user', fn (Builder $u) => $u->where('is_active', false)),
                            'walkin' => $query->whereNull('user_id'),
                            default => $query,
                        };
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}
