<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('invoice_code')->unique(); // Contoh: INV-20261128-XXXX
        $table->string('access_token', 64)->unique(); // Token rahasia pengganti login pembeli
        $table->string('buyer_name');
        $table->string('buyer_email');
        $table->string('buyer_whatsapp');
        $table->foreignId('product_id')->constrained()->restrictOnDelete();
        $table->integer('amount');
        $table->enum('status', ['pending', 'paid', 'expired'])->default('pending');
        $table->string('payment_method')->nullable();
        $table->string('payment_url')->nullable(); // Tautan bayar Tripay / Midtrans
        $table->timestamp('paid_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
