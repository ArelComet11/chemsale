<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Store;
use Illuminate\Foundation\Console\ServeCommand;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if ($this->app->runningInConsole() && class_exists(ServeCommand::class)) {
            // Pada Windows, `php artisan serve` menyaring env var sehingga TMP/TEMP/USERPROFILE hilang,
            // menyebabkan tmpfile() mengembalikan false saat Livewire memproses TemporaryUploadedFile.
            ServeCommand::$passthroughVariables = array_values(array_unique([
                ...ServeCommand::$passthroughVariables,
                'TMP',
                'TEMP',
                'TMPDIR',
                'USERPROFILE',
                'LOCALAPPDATA',
            ]));
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Data navigasi & footer website customer (kategori + kontak toko utama).
        View::composer(['layouts.web', 'layouts.app'], function ($view) {
            $view->with([
                'navCategories' => Category::query()
                    ->withCount(['products' => fn ($q) => $q->where('status', 'aktif')])
                    ->orderBy('nama_kategori')
                    ->get(['id', 'nama_kategori', 'slug']),
                'footerStore' => Store::aktif()->orderBy('id')->first(),
                'cartCount' => auth()->check()
                    ? (int) Cart::where('user_id', auth()->id())->sum('qty')
                    : 0,
            ]);
        });
    }
}
