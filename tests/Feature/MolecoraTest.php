<?php

/*
|--------------------------------------------------------------------------
| Regression test MOLECORA: branding, redesign, dan perbaikan bug
|--------------------------------------------------------------------------
| Jalankan: php artisan test --filter=Molecora
*/

use App\Models\Cart;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Services\OrderService;
use App\Support\Brand;
use Database\Seeders\RoleSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\URL;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    $this->withoutVite();
    config()->set('app.url', 'http://molecora.test');
    URL::forceRootUrl('http://molecora.test');
    $this->seed(RoleSeeder::class);

    $this->category = Category::factory()->create(['nama_kategori' => 'Asam & Basa']);
    $this->product = Product::factory()->create([
        'category_id' => $this->category->id,
        'nama_produk' => 'Asam Sulfat Uji',
        'harga' => 100000,
        'stok' => 10,
        'status' => 'aktif',
    ]);
    Store::create([
        'nama_toko' => 'Molecora Medan', 'alamat' => 'Jl. Industri No. 1', 'kota' => 'Medan',
        'provinsi' => 'Sumatera Utara', 'latitude' => 3.59, 'longitude' => 98.67, 'is_active' => true,
    ]);

    $this->customerUser = User::factory()->create(['role' => 'customer', 'is_active' => true, 'address' => 'Jl. Contoh 1']);
    $this->customerUser->assignRole('customer');
    $this->customer = Customer::create([
        'user_id' => $this->customerUser->id, 'nama' => $this->customerUser->name,
        'email' => $this->customerUser->email, 'telepon' => '0812', 'alamat' => 'Jl. Contoh 1',
    ]);
});

test('halaman publik website baru dapat dibuka', function () {
    $this->get('/')->assertOk()->assertSee('Asam Sulfat Uji');
    $this->get('/produk')->assertOk()->assertSee('Asam Sulfat Uji');
    $this->get('/produk?sort=harga_terendah&min_harga=50000&max_harga=200000&tersedia=1')->assertOk()->assertSee('Asam Sulfat Uji');
    $this->get('/produk?max_harga=1000')->assertOk()->assertDontSee('Asam Sulfat Uji')->assertSee('Produk tidak ditemukan');
    $this->get(route('produk.show', $this->product->slug))->assertOk()->assertSee('Masuk untuk membeli');
    $this->get('/berita')->assertOk();
    $this->get('/toko-kami')->assertOk()->assertSee('Molecora Medan');
    $this->get('/login')->assertOk()->assertSee('Selamat datang kembali');
    $this->get('/register')->assertOk();
    $this->get('/forgot-password')->assertOk();
});

test('halaman akun pelanggan dapat dibuka', function () {
    $this->actingAs($this->customerUser);

    $this->get('/akun')->assertOk()->assertSee('Halo,', false);
    $this->get('/keranjang')->assertOk()->assertSee('Keranjang Anda masih kosong');
    $this->get('/checkout')->assertRedirect(route('cart.index'));
    $this->get('/riwayat-pesanan?status=pending')->assertOk();
    $this->get('/profile')->assertOk();
});

test('ongkir checkout dihitung server, bukan dari input pelanggan', function () {
    config()->set('shipping.couriers.JNE.rate', 25000);
    $this->actingAs($this->customerUser);
    Cart::create(['user_id' => $this->customerUser->id, 'product_id' => $this->product->id, 'qty' => 2]);

    $this->get('/checkout')->assertOk()->assertSee('Rp 25.000');

    $this->post('/checkout', [
        'alamat' => 'Jl. Contoh 1', 'kota' => 'Medan', 'provinsi' => 'Sumatera Utara',
        'kurir' => 'JNE', 'ongkir' => 0, // dicoba dimanipulasi
    ])->assertRedirect();

    $order = Order::latest('id')->first();
    expect((float) $order->ongkir)->toBe(25000.0)
        ->and((float) $order->total)->toBe(225000.0)
        ->and($this->product->fresh()->stok)->toBe(8);

    $this->get(route('order.detail', $order->invoice))->assertOk()->assertSee($order->invoice);
});

test('kurir tidak dikenal ditolak saat checkout', function () {
    $this->actingAs($this->customerUser);
    Cart::create(['user_id' => $this->customerUser->id, 'product_id' => $this->product->id, 'qty' => 1]);

    $this->post('/checkout', ['alamat' => 'x', 'kota' => 'Medan', 'provinsi' => 'Sumut', 'kurir' => 'KurirPalsu'])
        ->assertSessionHasErrors('kurir');
});

test('produk nonaktif & melebihi stok tidak bisa masuk keranjang', function () {
    $this->actingAs($this->customerUser);
    $nonaktif = Product::factory()->create(['status' => 'nonaktif', 'stok' => 50]);

    $this->post(route('cart.store', $nonaktif), ['qty' => 1])->assertSessionHas('error');
    $this->post(route('cart.store', $this->product), ['qty' => 11])->assertSessionHas('error');
    $this->post(route('cart.store', $this->product), ['qty' => 3])->assertSessionHas('success');

    expect(Cart::where('user_id', $this->customerUser->id)->sum('qty'))->toBe(3);
});

test('checkout gagal bila produk di keranjang sudah nonaktif', function () {
    $this->actingAs($this->customerUser);
    Cart::create(['user_id' => $this->customerUser->id, 'product_id' => $this->product->id, 'qty' => 1]);
    $this->product->update(['status' => 'nonaktif']);

    $this->post('/checkout', ['alamat' => 'x', 'kota' => 'Medan', 'provinsi' => 'Sumut', 'kurir' => 'JNE'])
        ->assertSessionHasErrors('cart');
    expect(Order::count())->toBe(0);
});

test('orders:expire-pending membatalkan pesanan tanpa pembayaran & mengembalikan stok', function () {
    Cart::create(['user_id' => $this->customerUser->id, 'product_id' => $this->product->id, 'qty' => 4]);
    $order = app(OrderService::class)->checkout($this->customer, [
        'alamat' => 'x', 'kota' => 'Medan', 'provinsi' => 'Sumut', 'kurir' => 'JNE', 'ongkir' => 0,
    ]);
    expect($this->product->fresh()->stok)->toBe(6);

    // Pesanan lain yang sudah membuka Midtrans tidak boleh disentuh (ditangani webhook expire).
    Cart::create(['user_id' => $this->customerUser->id, 'product_id' => $this->product->id, 'qty' => 1]);
    $orderMidtrans = app(OrderService::class)->checkout($this->customer, [
        'alamat' => 'x', 'kota' => 'Medan', 'provinsi' => 'Sumut', 'kurir' => 'JNE', 'ongkir' => 0,
    ]);
    Payment::create(['order_id' => $orderMidtrans->id, 'midtrans_order_id' => $orderMidtrans->invoice.'-1', 'gross_amount' => $orderMidtrans->total, 'status' => 'pending']);

    Order::query()->update(['tanggal' => now()->subHours(30)]);

    $this->artisan('orders:expire-pending')->assertSuccessful();

    expect($order->fresh()->status)->toBe(Order::STATUS_DIBATALKAN)
        ->and($orderMidtrans->fresh()->status)->toBe(Order::STATUS_PENDING)
        ->and($this->product->fresh()->stok)->toBe(9);
});

test('API khusus admin/staff dapat diakses staff (perbaikan role:admin|staff)', function () {
    $staff = User::factory()->create(['role' => 'staff', 'is_active' => true]);
    $staff->assignRole('staff');

    Sanctum::actingAs($staff);
    $this->getJson('/api/dashboard')->assertOk();
    $this->getJson('/api/customers')->assertOk();

    Sanctum::actingAs($this->customerUser);
    $this->getJson('/api/dashboard')->assertForbidden();
});

test('API checkout mengabaikan ongkir dari klien', function () {
    config()->set('shipping.couriers.SiCepat.rate', 18000);
    Cart::create(['user_id' => $this->customerUser->id, 'product_id' => $this->product->id, 'qty' => 1]);
    Sanctum::actingAs($this->customerUser);

    $this->postJson('/api/checkout', [
        'alamat' => 'x', 'kota' => 'Medan', 'provinsi' => 'Sumut', 'kurir' => 'SiCepat', 'ongkir' => 1,
    ])->assertSuccessful();

    expect((float) Order::latest('id')->first()->ongkir)->toBe(18000.0);
});

test('branding MOLECORA tampil dan tidak ada identitas ChemSale di UI', function () {
    $pages = ['/', '/produk', route('produk.show', $this->product->slug), '/berita', '/toko-kami', '/login', '/register', '/forgot-password'];

    foreach ($pages as $url) {
        $this->get($url)->assertOk()->assertSee(Brand::NAME)->assertDontSee('ChemSale')->assertDontSee('chemsale');
    }

    $this->get('/')->assertSee('<title>'.e(Brand::fullTitle()).'</title>', false)
        ->assertSee('property="og:site_name" content="MOLECORA"', false)
        ->assertSee(Brand::TAGLINE);
    $this->get('/produk')->assertSee('<title>Katalog Produk · MOLECORA</title>', false);

    $this->actingAs($this->customerUser);
    foreach (['/akun', '/keranjang', '/riwayat-pesanan', '/profile'] as $url) {
        $this->get($url)->assertOk()->assertSee(Brand::NAME)->assertDontSee('ChemSale');
    }
});

test('halaman error, email, dan PDF memakai identitas MOLECORA', function () {
    $this->get('/halaman-yang-tidak-ada')->assertNotFound()
        ->assertSee(Brand::NAME)->assertSee(Brand::TAGLINE)->assertDontSee('ChemSale');

    expect(config('app.name'))->not->toBe('ChemSale');

    $mail = (new ResetPassword('token-uji'))
        ->toMail($this->customerUser)->render();
    expect((string) $mail)->toContain(Brand::NAME)->toContain('Laboratory Supplies')->not->toContain('ChemSale');

    $html = view('pdf.products', ['products' => Product::with('category')->get()])->render();
    expect($html)->toContain(Brand::NAME)->toContain('Daftar Produk')->not->toContain('ChemSale');
});

test('panel admin memakai brand MOLECORA', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $admin->assignRole('admin');

    expect(Filament\Facades\Filament::getPanel('admin')->getBrandName())->toBe(Brand::NAME);

    $this->get('/admin/login')->assertOk()->assertSee(Brand::NAME)->assertDontSee('ChemSale');
    $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Dashboard MOLECORA')->assertDontSee('ChemSale');
});
