<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('kode_produk')->unique();
            $table->string('nama_produk');
            $table->string('slug')->unique();
            $table->longText('deskripsi')->nullable();
            $table->longText('spesifikasi')->nullable(); // MSDS, kemurnian, kemasan, dsb.
            $table->decimal('harga', 15, 2)->default(0);
            $table->unsignedInteger('stok')->default(0);
            $table->string('satuan', 30)->default('kg'); // kg, liter, drum, botol, dsb.
            $table->string('gambar')->nullable(); // path di storage/app/public/products
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->boolean('is_populer')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'category_id']);

            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->fullText(['nama_produk', 'deskripsi']);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
