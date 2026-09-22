<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('ringkasan', 500)->nullable(); // ditampilkan di kartu list/beranda
            $table->longText('konten');
            $table->string('gambar')->nullable(); // path storage/app/public/articles
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // penulis (admin/staff)
            $table->timestamp('tanggal_terbit')->nullable();
            $table->enum('status', ['draft', 'terbit'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
