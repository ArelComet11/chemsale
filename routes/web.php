<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PurchaseOrderController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\ArticleController;
use App\Http\Controllers\Web\CartController;
use App\Http\Controllers\Web\CheckoutController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductController as WebProductController;
use App\Http\Controllers\Web\StoreController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Dashboard — WAJIB ADA karena Breeze/AuthenticatedSessionController
| melakukan redirect()->route('dashboard') setelah login berhasil.
| Di sini kita alihkan sesuai role: admin/staff -> Admin Panel, customer -> Home.
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = auth()->user();

    return in_array($user->role, ['admin', 'staff'])
        ? redirect()->route('admin.dashboard')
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

/*
|--------------------------------------------------------------------------
| Admin Panel — hanya role admin & staff (lihat App\Http\Middleware\EnsureUserIsAdminOrStaff)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin_staff'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kategori', CategoryController::class);
    Route::resource('produk', ProductController::class);
    Route::get('produk-export/pdf', [ProductController::class, 'exportPdf'])->name('produk.export.pdf');
    Route::get('produk-export/excel', [ProductController::class, 'exportExcel'])->name('produk.export.excel');
    Route::post('produk-import/excel', [ProductController::class, 'importExcel'])->name('produk.import.excel');

    Route::resource('customer', CustomerController::class)->except(['create', 'store']);
    Route::resource('supplier', SupplierController::class);

    Route::resource('purchase-order', PurchaseOrderController::class);
    Route::patch('purchase-order/{purchaseOrder}/status', [PurchaseOrderController::class, 'updateStatus'])->name('purchase-order.status');
    Route::get('purchase-order/{purchaseOrder}/cetak', [PurchaseOrderController::class, 'cetak'])->name('purchase-order.cetak');

    Route::get('transaksi', [OrderController::class, 'index'])->name('transaksi.index');
    Route::get('transaksi/{order:invoice}', [OrderController::class, 'show'])->name('transaksi.show');
    Route::patch('transaksi/{order:invoice}/status', [OrderController::class, 'updateStatus'])->name('transaksi.status');
    Route::get('transaksi/{order:invoice}/invoice', [OrderController::class, 'cetakInvoice'])->name('transaksi.invoice');

    Route::get('laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('laporan/pdf', [ReportController::class, 'exportPdf'])->name('laporan.export.pdf');
    Route::get('laporan/excel', [ReportController::class, 'exportExcel'])->name('laporan.export.excel');

    Route::resource('berita', AdminArticleController::class);
    Route::resource('toko', AdminStoreController::class);
});

require __DIR__.'/auth.php';
