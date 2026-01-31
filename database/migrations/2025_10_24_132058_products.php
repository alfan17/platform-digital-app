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

            // Informasi Dasar Produk/Iklan
            $table->string('name'); // Judul iklan/produk
            // $table->text('description')->nullable(); // Deskripsi lengkap
            $table->string('category')->nullable(); // Kategori produk/iklan

            // Informasi Harga dan Bisnis
            $table->decimal('price', 15, 2)->nullable(); // Harga produk
            $table->integer('duration')->nullable(); // Durasi
            $table->string('type_duration', 20)->nullable(); // Durasi

            // Status dan Visibility
            $table->enum('status', ['draft', 'active', 'paused', 'expired', 'rejected'])->default('draft');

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
