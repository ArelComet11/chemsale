<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // order_id unik yang dikirim ke Midtrans (invoice + timestamp), BEDA dari invoice biasa
            // karena tiap percobaan bayar ulang butuh order_id baru. Disimpan supaya bisa
            // dipakai cek status transaksi ke Midtrans (Transaction::status) tanpa webhook.
            $table->string('midtrans_order_id')->nullable()->after('order_id');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('midtrans_order_id');
        });
    }
};
