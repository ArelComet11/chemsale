<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Akun')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(User::class, 'email', ignoreRecord: true),
                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->revealable()
                            ->minLength(8)
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                            ->helperText('Kosongkan saat edit jika tidak ingin mengubah password.'),
                        TextInput::make('phone')
                            ->label('Telepon')
                            ->maxLength(20),
                        Textarea::make('address')
                            ->label('Alamat')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Role & Hak Akses')
                    ->schema([
                        Select::make('role')
                            ->label('Role Utama')
                            ->options([
                                'admin' => 'Admin (Akses Penuh)',
                                'staff' => 'Staff (Operasional)',
                                'customer' => 'Customer (Hanya Website / API)',
                            ])
                            ->default('staff')
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Akun Aktif')
                            ->default(true),
                        CheckboxList::make('direct_permissions')
                            ->label('Permission Tambahan (Opsional)')
                            ->helperText('Role Admin dan Staff sudah memiliki permission bawaan. Centang tambahan hanya bila diperlukan.')
                            ->options(fn (): array => Permission::query()
                                ->where('guard_name', 'web')
                                ->orderBy('name')
                                ->pluck('name', 'name')
                                ->all())
                            ->columns(3)
                            ->columnSpanFull()
                            ->afterStateHydrated(function (CheckboxList $component, ?User $record): void {
                                if ($record) {
                                    $component->state($record->getDirectPermissions()->pluck('name')->all());
                                }
                            })
                            ->dehydrated(false),
                    ])
                    ->columns(2),
            ]);
    }
}
