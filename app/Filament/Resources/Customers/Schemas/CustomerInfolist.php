<?php

namespace App\Filament\Resources\Customers\Schemas;

use App\Models\Customer;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Customer')
                    ->schema([
                        TextEntry::make('nama')->label('Nama Lengkap')->weight('bold'),
                        TextEntry::make('email')->label('Email')->placeholder('-'),
                        TextEntry::make('telepon')->label('Telepon')->placeholder('-'),
                        TextEntry::make('alamat')->label('Alamat')->placeholder('-')->columnSpanFull(),
                        IconEntry::make('user.is_active')
                            ->label('Status Akun')
                            ->boolean()
                            ->placeholder('Tanpa Akun (Walk-in)'),
                        TextEntry::make('jumlah_pembelian')
                            ->label('Jumlah Transaksi Valid')
                            ->badge(),
                        TextEntry::make('total_belanja')
                            ->label('Total Pembelian Valid')
                            ->state(fn (Customer $record): float => $record->total_belanja)
                            ->money('IDR', decimalPlaces: 0)
                            ->weight('bold'),
                        TextEntry::make('created_at')
                            ->label('Bergabung')
                            ->dateTime('d/m/Y H:i'),
                    ])
                    ->columns(2),
            ]);
    }
}
