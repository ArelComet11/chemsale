<?php

use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Filament\Resources\Articles\Pages\ListArticles;
use App\Models\Article;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->withoutVite();

    Artisan::call('migrate', ['--path' => 'database/migrations/0001_01_01_000000_create_users_table.php']);
    Artisan::call('migrate', ['--path' => 'database/migrations/2026_01_10_000000_create_permission_tables.php']);
    Artisan::call('migrate', ['--path' => 'database/migrations/2026_01_11_000000_create_categories_table.php']);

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

    Artisan::call('migrate', ['--path' => 'database/migrations/2026_01_11_000008_create_carts_table.php']);
    Artisan::call('migrate', ['--path' => 'database/migrations/2026_03_01_000000_create_articles_table.php']);
    Artisan::call('migrate', ['--path' => 'database/migrations/2026_03_01_000001_create_stores_table.php']);
    $this->seed(RoleSeeder::class);
});

test('admin can create, edit, update, and delete berita via Filament ArticleResource', function () {
    Storage::fake('public');

    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $admin->assignRole('admin');
    $this->actingAs($admin);

    $image = UploadedFile::fake()->image('sampul.jpg', 400, 300);

    Livewire::test(CreateArticle::class)
        ->fillForm([
            'judul' => 'Berita Filament Baru',
            'ringkasan' => 'Ringkasan singkat',
            'konten' => 'Isi berita lengkap.',
            'gambar' => $image,
            'status' => 'terbit',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $article = Article::where('judul', 'Berita Filament Baru')->firstOrFail();
    expect($article->gambar)->not->toBeNull();
    expect($article->tanggal_terbit)->not->toBeNull();
    Storage::disk('public')->assertExists($article->gambar);

    // Edit page loads existing record & image
    Livewire::test(EditArticle::class, ['record' => $article->getKey()])
        ->assertFormSet([
            'judul' => 'Berita Filament Baru',
            'status' => 'terbit',
        ])
        ->fillForm([
            'judul' => 'Berita Diperbarui',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $article->refresh();
    expect($article->judul)->toBe('Berita Diperbarui');

    // Public pages and /media fallback serve article & image
    $this->get(route('berita.index'))
        ->assertOk()
        ->assertSee('Berita Diperbarui')
        ->assertSee($article->gambarUrl(), false);

    $this->get(route('berita.show', $article->slug))
        ->assertOk()
        ->assertSee('Berita Diperbarui');

    $this->get($article->gambarUrl())->assertOk();

    // Delete from ListArticles
    Livewire::test(ListArticles::class)
        ->callTableAction('delete', $article);

    expect(Article::find($article->id))->toBeNull();
});

test('article falls back to placeholder when stored image file is missing', function () {
    Storage::fake('public');

    $article = Article::create([
        'judul' => 'Artikel Tanpa File',
        'konten' => 'Konten',
        'gambar' => 'articles/hilang.jpg',
        'status' => 'terbit',
    ]);

    expect($article->gambarUrl())->toEndWith('/images/product-placeholder.png');
});
