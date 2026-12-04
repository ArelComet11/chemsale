<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Profil Customer')
                    ->schema([
                        TextInput::make('nama')
                            ->label('Nama')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('telepon')
                            ->label('Telepon')
                            ->maxLength(20),
                        Textarea::make('alamat')
                            ->label('Alamat')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Status Akun Login')
                    ->visible(fn ($record): bool => $record?->user !== null)
                    ->schema([
                        Toggle::make('user_is_active')
                            ->label('Akun Aktif')
                            ->helperText('Jika dinonaktifkan, customer tidak dapat login ke website maupun API.')
                            ->afterStateHydrated(fn (Toggle $component, $record) => $component->state((bool) $record?->user?->is_active))
                            ->dehydrated(false),
                    ]),
            ]);
    }
}
