<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('transaction_id')->nullable()->index(); // dari Midtrans
            $table->string('payment_type')->nullable(); // bank_transfer, gopay, qris, credit_card, dst.
            $table->decimal('gross_amount', 15, 2);
            $table->enum('status', ['pending', 'settlement', 'capture', 'deny', 'cancel', 'expire', 'failure', 'refund'])
                ->default('pending');
            $table->string('snap_token')->nullable();
            $table->string('pdf_url')->nullable(); // link bukti pembayaran dari Midtrans
            $table->json('raw_response')->nullable(); // simpan payload callback mentah untuk audit
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
