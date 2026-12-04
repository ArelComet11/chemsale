<?php

namespace App\Filament\Resources\Stores\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StoreForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Toko')
                    ->schema([
                        TextInput::make('nama_toko')
                            ->label('Nama Toko')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('telepon')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->maxLength(20),
                        TextInput::make('jam_operasional')
                            ->label('Jam Operasional')
                            ->placeholder('Senin–Sabtu, 08.00–17.00 WIB')
                            ->maxLength(150),
                        Toggle::make('is_active')
                            ->label('Tampilkan di Halaman "Toko Kami"')
                            ->default(true),
                        Textarea::make('alamat')
                            ->label('Alamat Lengkap')
                            ->rows(2)
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('kota')
                            ->label('Kota')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('provinsi')
                            ->label('Provinsi')
                            ->required()
                            ->maxLength(100),
                    ])
                    ->columns(2),

                Section::make('Koordinat Google Maps')
                    ->description('Klik kanan titik lokasi di Google Maps untuk menyalin nilai Latitude dan Longitude.')
                    ->schema([
                        TextInput::make('latitude')
                            ->label('Latitude')
                            ->numeric()
                            ->minValue(-90)
                            ->maxValue(90)
                            ->placeholder('3.5951956')
                            ->required(),
                        TextInput::make('longitude')
                            ->label('Longitude')
                            ->numeric()
                            ->minValue(-180)
                            ->maxValue(180)
                            ->placeholder('98.6722227')
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }
}
