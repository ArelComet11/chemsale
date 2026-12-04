<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use App\Support\Brand;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->profile()
            ->brandName(Brand::NAME)
            ->brandLogo(fn () => view('filament.brand-logo'))
            ->brandLogoHeight('2.25rem')
            ->favicon(Brand::favicon())
            ->colors([
                // Palet MOLECORA — lihat juga resources/css/app.css (website) & public/css/molecora-admin.css
                'primary' => [
                    50 => '#EAF6FD', 100 => '#D3ECFA', 200 => '#A9D8F4', 300 => '#73BDEA', 400 => '#3C9DD8',
                    500 => '#1E88C8', 600 => '#1677B8', 700 => '#125F95', 800 => '#124F7A', 900 => '#133F60', 950 => '#0B2740',
                ],
                'info' => [
                    50 => '#E7F9FC', 100 => '#C7F0F6', 200 => '#95E2EE', 300 => '#5CCFE0', 400 => '#2FC0D3',
                    500 => '#16B8C9', 600 => '#1297A6', 700 => '#127A87', 800 => '#15626D', 900 => '#16515B', 950 => '#07343B',
                ],
                // Abu-abu bernuansa navy (dark mode tidak hitam pekat)
                'gray' => [
                    50 => '#F5F8FC', 100 => '#EDF2F8', 200 => '#E2E8F0', 300 => '#C6D3E1', 400 => '#9FB3C8',
                    500 => '#7B93AD', 600 => '#5B7590', 700 => '#3E5873', 800 => '#243B53', 900 => '#132538', 950 => '#0D1A28',
                ],
                'success' => Color::hex('#16A36A'),
                'warning' => Color::hex('#F2A93B'),
                'danger' => Color::hex('#DC4C4C'),
            ])
            ->font('Inter')
            ->sidebarCollapsibleOnDesktop()
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->sidebarWidth('17rem')
            ->collapsedSidebarWidth('4.75rem')
            ->navigationGroups([
                NavigationGroup::make('Master Data'),
                NavigationGroup::make('Transaksi'),
                NavigationGroup::make('Konten'),
                NavigationGroup::make('Laporan'),
                NavigationGroup::make('Sistem'),
            ])
            // Tema MOLECORA: font heading, stylesheet admin, dan animasi ringan.
            ->renderHook(PanelsRenderHook::HEAD_END, fn (): string => view('filament.hooks.head')->render())
            ->renderHook(PanelsRenderHook::BODY_END, fn (): string => view('filament.hooks.body-end')->render())
            ->renderHook(PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, fn (): string => view('filament.hooks.login-intro')->render())
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
