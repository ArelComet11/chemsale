<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\AccountController;
use App\Http\Controllers\Web\ArticleController;
use App\Http\Controllers\Web\CartController;
use App\Http\Controllers\Web\CheckoutController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductController as WebProductController;
use App\Http\Controllers\Web\StoreController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Dashboard — Breeze/AuthenticatedSessionController melakukan redirect()->route('dashboard')
| setelah login berhasil. Admin/Staff diarahkan ke panel Filament (/admin), customer ke Home.
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = auth()->user();

    return in_array($user->role, ['admin', 'staff'], true)
        ? redirect()->route('filament.admin.pages.dashboard')
        : redirect()->route('home');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Website Customer (publik)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [WebProductController::class, 'index'])->name('produk.index');
Route::get('/produk/{product:slug}', [WebProductController::class, 'show'])->name('produk.show');

Route::get('/berita', [ArticleController::class, 'index'])->name('berita.index');
Route::get('/berita/{article:slug}', [ArticleController::class, 'show'])->name('berita.show');
Route::get('/toko-kami', [StoreController::class, 'index'])->name('toko.index');

Route::middleware('auth')->group(function () {
    Route::get('/akun', [AccountController::class, 'index'])->name('akun.dashboard');

    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/{product}', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/riwayat-pesanan', [CheckoutController::class, 'riwayat'])->name('order.riwayat');
    Route::get('/riwayat-pesanan/{order:invoice}', [CheckoutController::class, 'detail'])->name('order.detail');
});

/*
|--------------------------------------------------------------------------
| Profile (Breeze default)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/media/{path}', function (string $path) {
    abort_if(str_contains($path, '..'), 403);

    $disk = Storage::disk('public');
    abort_unless($disk->exists($path), 404);

    return $disk->response($path);
})->where('path', '.*')->name('media.public');

require __DIR__.'/auth.php';
