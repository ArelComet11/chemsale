<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Models\Article;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Konten Berita')
                    ->schema([
                        TextInput::make('judul')
                            ->label('Judul Berita')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Set $set, ?Article $record): void {
                                if (! $record && filled($state)) {
                                    $set('slug', Str::slug($state).'-'.Str::lower(Str::random(5)));
                                }
                            }),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->maxLength(255)
                            ->unique(Article::class, 'slug', ignoreRecord: true),
                        Textarea::make('ringkasan')
                            ->label('Ringkasan')
                            ->helperText('Ditampilkan di kartu daftar berita (maks. 500 karakter).')
                            ->maxLength(500)
                            ->rows(2)
                            ->columnSpanFull(),
                        Textarea::make('konten')
                            ->label('Konten Berita')
                            ->helperText('Baris baru otomatis menjadi paragraf baru di halaman website customer.')
                            ->rows(10)
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Publikasi & Gambar Sampul')
                    ->schema([
                        FileUpload::make('gambar')
                            ->label('Thumbnail / Gambar Sampul')
                            ->image()
                            ->disk('public')
                            ->directory('articles')
                            ->visibility('public')
                            ->maxSize(5120)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->helperText('Format JPG, PNG, atau WEBP. Maksimal 5 MB.'),
                        DateTimePicker::make('tanggal_terbit')
                            ->label('Tanggal Publikasi')
                            ->default(now())
                            ->helperText('Kosongkan untuk otomatis memakai waktu saat diterbitkan.'),
                        Select::make('status')
                            ->label('Status Publikasi')
                            ->options([
                                'draft' => 'Draft',
                                'terbit' => 'Terbit',
                            ])
                            ->default('draft')
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }
}
