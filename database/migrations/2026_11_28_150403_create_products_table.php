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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('slug')->unique();
        $table->enum('type', ['digital_file', 'course'])->default('digital_file');
        $table->string('category')->nullable(); // Misal: Perangkat Ajar, Bank Soal, Kursus
        $table->integer('price');
        $table->text('description')->nullable();
        $table->string('thumbnail')->nullable(); // Path gambar sampul di storage/app/public/thumbnails
        $table->string('file_path')->nullable(); // Path file asli di storage/app/private/products
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
