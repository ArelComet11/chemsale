<?php

use App\Exports\ProductsExport;
use App\Exports\ReportExport;
use App\Filament\Pages\Dashboard;
use App\Filament\Pages\Reports;
use App\Filament\Resources\Articles\ArticleResource;
use App\Filament\Resources\Categories\CategoryResource;
use App\Filament\Resources\Customers\CustomerResource;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Payments\PaymentResource;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\PurchaseOrders\Pages\CreatePurchaseOrder;
use App\Filament\Resources\PurchaseOrders\PurchaseOrderResource;
use App\Filament\Resources\Stores\StoreResource;
use App\Filament\Resources\Suppliers\SupplierResource;
use App\Filament\Resources\Users\UserResource;
use App\Filament\Widgets\AdminStatsOverview;
use App\Filament\Widgets\OrderStatusChartWidget;
use App\Filament\Widgets\RevenueChartWidget;
use App\Filament\Widgets\SalesChartWidget;
use App\Filament\Widgets\TopProductsChartWidget;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Store;
use App\Models\Supplier;
use App\Models\User;
use App\Services\MidtransService;
use App\Services\OrderService;
use App\Services\PurchaseOrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\Sanctum;
use Livewire\Livewire;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

uses(TestCase::class);

function setupChemsaleSqliteSchema(): void
{
    $migrations = [
        'database/migrations/0001_01_01_000000_create_users_table.php',
        'database/migrations/0001_01_01_000001_create_cache_table.php',
        'database/migrations/0001_01_01_000002_create_jobs_table.php',
        'database/migrations/0001_01_01_000003_create_personal_access_tokens_table.php',
        'database/migrations/2026_01_10_000000_create_permission_tables.php',
        'database/migrations/2026_01_11_000000_create_categories_table.php',
    ];

    foreach ($migrations as $path) {
        Artisan::call('migrate', ['--path' => $path]);
    }

    // Create products without MySQL-only fullText index so SQLite tests match production columns.
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained('categories');
        $table->string('kode_produk')->unique();
        $table->string('nama_produk');
        $table->string('slug')->unique();
        $table->longText('deskripsi')->nullable();
        $table->longText('spesifikasi')->nullable();
        $table->decimal('harga', 15, 2)->default(0);
        $table->unsignedInteger('stok')->default(0);
        $table->string('satuan', 30)->default('kg');
        $table->string('gambar')->nullable();
        $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
        $table->boolean('is_populer')->default(false);
        $table->timestamps();
        $table->softDeletes();
    });

    $remaining = [
        'database/migrations/2026_01_11_000002_create_customers_table.php',
        'database/migrations/2026_01_11_000003_create_suppliers_table.php',
        'database/migrations/2026_01_11_000004_create_purchase_orders_table.php',
        'database/migrations/2026_01_11_000005_create_orders_table.php',
        'database/migrations/2026_01_11_000006_create_payments_table.php',
        'database/migrations/2026_01_11_000007_create_shipping_table.php',
        'database/migrations/2026_01_11_000008_create_carts_table.php',
        'database/migrations/2026_02_01_000000_add_midtrans_order_id_to_payments_table.php',
        'database/migrations/2026_03_01_000000_create_articles_table.php',
        'database/migrations/2026_03_01_000001_create_stores_table.php',
    ];

    foreach ($remaining as $path) {
        Artisan::call('migrate', ['--path' => $path]);
    }
}

beforeEach(function () {
    setupChemsaleSqliteSchema();
    $this->seed(RoleSeeder::class);
});

test('panel authentication enforces admin and staff roles and blocks customers and inactive users', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $admin->assignRole('admin');

    $staff = User::factory()->create(['role' => 'staff', 'is_active' => true]);
    $staff->assignRole('staff');

    $inactiveStaff = User::factory()->create(['role' => 'staff', 'is_active' => false]);
    $inactiveStaff->assignRole('staff');

    $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);
    $customer->assignRole('customer');

    $this->get('/admin/login')->assertOk();

    $this->actingAs($admin)->get('/admin')->assertOk();
    $this->actingAs($staff)->get('/admin')->assertOk();
    $this->actingAs($inactiveStaff)->get('/admin')->assertForbidden();
    $this->actingAs($customer)->get('/admin')->assertForbidden();

    // Dashboard redirect sends admin/staff to Filament /admin
    $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('filament.admin.pages.dashboard'));
    $this->actingAs($customer)->get('/dashboard')->assertRedirect(route('home'));
});

test('rbac permissions separate admin and staff and lock payment mutations', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $admin->assignRole('admin');

    $staff = User::factory()->create(['role' => 'staff', 'is_active' => true]);
    $staff->assignRole('staff');

    // Admin has access to all modules
    $this->actingAs($admin);
    expect(UserResource::canViewAny())->toBeTrue();
    expect(StoreResource::canCreate())->toBeTrue();
    expect(CategoryResource::canCreate())->toBeTrue();
    expect(ArticleResource::canCreate())->toBeTrue();
    expect(Reports::canAccess())->toBeTrue();
    expect(PaymentResource::canViewAny())->toBeTrue();
    expect(PaymentResource::canCreate())->toBeFalse();

    // Staff has operational access, denied admin-only mutations
    $this->actingAs($staff);
    expect(ProductResource::canCreate())->toBeTrue();
    expect(SupplierResource::canCreate())->toBeTrue();
    expect(PurchaseOrderResource::canCreate())->toBeTrue();
    expect(OrderResource::canViewAny())->toBeTrue();
    expect(CustomerResource::canViewAny())->toBeTrue();
    expect(UserResource::canViewAny())->toBeFalse();
    expect(StoreResource::canViewAny())->toBeFalse();
    expect(CategoryResource::canCreate())->toBeFalse();
    expect(ArticleResource::canCreate())->toBeFalse();
    expect(CustomerResource::canCreate())->toBeFalse();
    expect(PaymentResource::canCreate())->toBeFalse();

    $this->get('/admin/users')->assertForbidden();
    $this->get('/admin/stores')->assertForbidden();
});

test('product crud, validation, pdf export, and excel export work properly', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $admin->assignRole('admin');
    $this->actingAs($admin);

    $cat = Category::factory()->create();

    Livewire::test(CreateProduct::class)
        ->fillForm([
            'category_id' => $cat->id,
            'kode_produk' => 'CHM-TEST-01',
            'nama_produk' => 'Asam Asetat Glasial',
            'slug' => 'asam-asetat-glasial',
            'harga' => 125000,
            'stok' => 50,
            'satuan' => 'liter',
            'status' => 'aktif',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $product = Product::where('kode_produk', 'CHM-TEST-01')->firstOrFail();

    // Negative stock/price rejected
    Livewire::test(EditProduct::class, ['record' => $product->getKey()])
        ->fillForm(['harga' => -10, 'stok' => -5])
        ->call('save')
        ->assertHasFormErrors(['harga', 'stok']);

    // PDF & Excel exports render cleanly
    $pdf = Pdf::loadView('pdf.products', ['products' => Product::with('category')->get()])->output();
    expect($pdf)->toContain('%PDF');

    Excel::fake();
    Excel::download(new ProductsExport, 'products.xlsx');
    Excel::assertDownloaded('products.xlsx');
});

test('purchase order increments stock once and prevents double receipt', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $admin->assignRole('admin');
    $this->actingAs($admin);

    $supplier = Supplier::factory()->create();
    $product = Product::factory()->create(['stok' => 10, 'harga' => 50000]);

    Livewire::test(CreatePurchaseOrder::class)
        ->fillForm([
            'supplier_id' => $supplier->id,
            'tanggal' => now()->toDateString(),
            'items' => [
                ['product_id' => $product->id, 'qty' => 25, 'harga' => 40000],
            ],
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $po = PurchaseOrder::firstOrFail();
    expect((float) $po->total)->toBe(1000000.0);
    expect($product->fresh()->stok)->toBe(10);

    $service = app(PurchaseOrderService::class);
    $service->updateStatus($po, 'dipesan');
    expect($product->fresh()->stok)->toBe(10);

    $service->updateStatus($po, 'diterima');
    expect($product->fresh()->stok)->toBe(35);

    // Prevent reverting or double receiving
    expect(fn () => $service->updateStatus($po->fresh(), 'dipesan'))
        ->toThrow(ValidationException::class);
    expect(fn () => $service->update($po->fresh(), [
        'supplier_id' => $supplier->id,
        'tanggal' => now()->toDateString(),
        'items' => [['product_id' => $product->id, 'qty' => 1, 'harga' => 1000]],
    ]))->toThrow(ValidationException::class);

    // Calling diterima again stays idempotent (no double increment)
    $service->updateStatus($po->fresh(), 'diterima');
    expect($product->fresh()->stok)->toBe(35);

    $pdf = Pdf::loadView('pdf.purchase-order', ['purchaseOrder' => $po->load(['items.product', 'supplier', 'user'])])->output();
    expect($pdf)->toContain('%PDF');
});

test('order lifecycle, stock restoration, and midtrans webhook security work properly', function () {
    config()->set('services.midtrans.server_key', 'SB-Mid-server-test-key');

    $customerUser = User::factory()->create(['role' => 'customer', 'is_active' => true]);
    $customerUser->assignRole('customer');
    $customer = Customer::create([
        'user_id' => $customerUser->id,
        'nama' => $customerUser->name,
        'email' => $customerUser->email,
        'telepon' => '08123456789',
        'alamat' => 'Jl. Industri No. 1',
    ]);

    $product = Product::factory()->create(['stok' => 20, 'harga' => 100000, 'status' => 'aktif']);
    Cart::create(['user_id' => $customerUser->id, 'product_id' => $product->id, 'qty' => 4]);

    $orderService = app(OrderService::class);
    $order = $orderService->checkout($customer, [
        'alamat' => 'Jl. Industri No. 1',
        'kota' => 'Medan',
        'provinsi' => 'Sumatera Utara',
        'kurir' => 'JNE',
        'ongkir' => 25000,
    ]);

    expect((float) $order->total)->toBe(425000.0);
    expect($product->fresh()->stok)->toBe(16);

    // Admin cannot forge paid status manually
    expect(fn () => $orderService->updateStatus($order, Order::STATUS_PAID))
        ->toThrow(ValidationException::class);

    $midtransOrderId = $order->invoice.'-1700000000';
    $payment = Payment::create([
        'order_id' => $order->id,
        'midtrans_order_id' => $midtransOrderId,
        'gross_amount' => $order->total,
        'status' => Payment::STATUS_PENDING,
    ]);

    $midtrans = app(MidtransService::class);

    // Invalid signature rejected with 403
    expect(fn () => $midtrans->handleNotification([
        'order_id' => $midtransOrderId,
        'status_code' => '200',
        'gross_amount' => '425000.00',
        'transaction_status' => 'settlement',
        'signature_key' => 'invalid-signature',
    ]))->toThrow(HttpException::class);

    // Valid signature settles payment and marks order paid
    $sig = hash('sha512', $midtransOrderId.'200'.'425000.00'.'SB-Mid-server-test-key');
    $payload = [
        'order_id' => $midtransOrderId,
        'status_code' => '200',
        'gross_amount' => '425000.00',
        'transaction_status' => 'settlement',
        'fraud_status' => 'accept',
        'transaction_id' => 'trx-mid-001',
        'payment_type' => 'bank_transfer',
        'signature_key' => $sig,
    ];

    $this->postJson('/api/payment/callback', $payload)->assertOk();
    expect($order->fresh()->status)->toBe(Order::STATUS_PAID);
    expect($payment->fresh()->status)->toBe(Payment::STATUS_SETTLEMENT);

    // Duplicate & regression webhook prevented
    $expireSig = hash('sha512', $midtransOrderId.'202'.'425000.00'.'SB-Mid-server-test-key');
    $this->postJson('/api/payment/callback', [
        ...$payload,
        'status_code' => '202',
        'transaction_status' => 'expire',
        'signature_key' => $expireSig,
    ])->assertOk();
    expect($order->fresh()->status)->toBe(Order::STATUS_PAID);
    expect($payment->fresh()->status)->toBe(Payment::STATUS_SETTLEMENT);

    // Valid admin workflow: paid -> packing -> dibatalkan restores stock
    $orderService->updateStatus($order->fresh(), Order::STATUS_PACKING);
    $orderService->updateStatus($order->fresh(), Order::STATUS_DIBATALKAN);
    expect($order->fresh()->status)->toBe(Order::STATUS_DIBATALKAN);
    expect($product->fresh()->stok)->toBe(20);

    $pdf = Pdf::loadView('pdf.invoice', ['order' => $order->fresh()->load(['items.product', 'customer', 'shipping', 'latestPayment'])])->output();
    expect($pdf)->toContain('%PDF');
});

test('dashboard widgets, reports, customer website, and sanctum api work cleanly', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $admin->assignRole('admin');

    $customerUser = User::factory()->create(['role' => 'customer', 'is_active' => true]);
    $customerUser->assignRole('customer');
    $customer = Customer::create(['user_id' => $customerUser->id, 'nama' => 'Customer Uji']);

    $product = Product::factory()->create(['stok' => 5, 'harga' => 150000, 'status' => 'aktif']);

    // One paid order (counted in revenue) and one cancelled order (excluded)
    Order::create([
        'customer_id' => $customer->id,
        'tanggal' => now(),
        'subtotal' => 150000,
        'ongkir' => 0,
        'total' => 150000,
        'status' => Order::STATUS_PAID,
    ]);
    Order::create([
        'customer_id' => $customer->id,
        'tanggal' => now(),
        'subtotal' => 999000,
        'ongkir' => 0,
        'total' => 999000,
        'status' => Order::STATUS_DIBATALKAN,
    ]);

    Store::create([
        'nama_toko' => 'ChemSale Medan',
        'alamat' => 'Jl. Kimia No. 1',
        'kota' => 'Medan',
        'provinsi' => 'Sumatera Utara',
        'latitude' => 3.59,
        'longitude' => 98.67,
        'is_active' => true,
    ]);

    $this->actingAs($admin);

    Livewire::test(Dashboard::class)->assertOk();
    Livewire::test(AdminStatsOverview::class)
        ->assertSee('Rp 150.000')
        ->assertDontSee('Rp 999.000');
    Livewire::test(SalesChartWidget::class)->assertOk();
    Livewire::test(RevenueChartWidget::class)->assertOk();
    Livewire::test(TopProductsChartWidget::class)->assertOk();
    Livewire::test(OrderStatusChartWidget::class)->assertOk();

    Livewire::test(Reports::class)
        ->assertOk()
        ->assertSee('Rp 150.000');

    Excel::fake();
    Excel::download(new ReportExport, 'laporan.xlsx');
    Excel::assertDownloaded('laporan.xlsx');

    // Customer website routes
    $this->actingAs($customerUser);
    $this->get('/')->assertOk();
    $this->get('/produk')->assertOk()->assertSee($product->nama_produk);
    $this->get('/toko-kami')->assertOk()->assertSee('ChemSale Medan');
    $this->get('/riwayat-pesanan')->assertOk();

    // Customer checkout form renders shipping address and courier sections visibly (without scroll-reveal hiding)
    Cart::create(['user_id' => $customerUser->id, 'product_id' => $product->id, 'qty' => 1]);
    $this->get('/checkout')
        ->assertOk()
        ->assertSee('Alamat pengiriman')
        ->assertSee('name="alamat"', false)
        ->assertSee('name="kota"', false)
        ->assertSee('name="provinsi"', false)
        ->assertSee('Pilihan pengiriman')
        ->assertDontSee('<section class="card card-body" data-reveal>', false);

    // Sanctum API endpoints
    Sanctum::actingAs($customerUser);
    $this->getJson('/api/products')->assertOk()->assertJsonFragment(['nama_produk' => $product->nama_produk]);
    $this->getJson('/api/orders')->assertOk();
});
