<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Produk')
                    ->schema([
                        Select::make('category_id')
                            ->label('Kategori')
                            ->relationship('category', 'nama_kategori')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('kode_produk')
                            ->label('SKU / Kode Produk')
                            ->required()
                            ->maxLength(50)
                            ->unique(Product::class, 'kode_produk', ignoreRecord: true),
                        TextInput::make('nama_produk')
                            ->label('Nama Produk')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Set $set, ?Product $record): void {
                                if (! $record && filled($state)) {
                                    $set('slug', Str::slug($state).'-'.Str::lower(Str::random(5)));
                                }
                            }),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->maxLength(255)
                            ->unique(Product::class, 'slug', ignoreRecord: true),
                        Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),
                        Textarea::make('spesifikasi')
                            ->label('Spesifikasi & MSDS')
                            ->placeholder('Kemurnian, kemasan, MSDS, dsb.')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Harga, Stok & Status')
                    ->schema([
                        TextInput::make('harga')
                            ->label('Harga Jual (Rp)')
                            ->numeric()
                            ->minValue(0)
                            ->prefix('Rp')
                            ->required(),
                        TextInput::make('stok')
                            ->label('Stok Tersedia')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required(),
                        TextInput::make('satuan')
                            ->label('Satuan')
                            ->default('kg')
                            ->maxLength(30)
                            ->required(),
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'aktif' => 'Aktif',
                                'nonaktif' => 'Nonaktif',
                            ])
                            ->default('aktif')
                            ->required(),
                        Toggle::make('is_populer')
                            ->label('Tandai sebagai Produk Populer')
                            ->default(false),
                    ])
                    ->columns(2),

                Section::make('Media Produk')
                    ->schema([
                        FileUpload::make('gambar')
                            ->label('Gambar Produk')
                            ->image()
                            ->disk('public')
                            ->directory('products')
                            ->visibility('public')
                            ->maxSize(5120)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->helperText('Format JPG, PNG, atau WEBP. Maksimal 5 MB.'),
                    ]),
            ]);
    }
}
