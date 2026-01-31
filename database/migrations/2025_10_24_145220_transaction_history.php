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
        // Schema::create('transaction', function (Blueprint $table) {
        //     $table->id();

        //     // Relasi dengan User dan Product
        //     $table->string('invoice_number')->unique(); // Nomor invoice
        //     $table->foreignId('user_id')->constrained()->onDelete('cascade');
        //     $table->foreignId('product_id')->constrained()->onDelete('cascade');

        //     // Method Payment
        //     $table->foreignId('method_payment_id')->nullable()->constrained()->onDelete('set null');

        //     // Status Transaksi
        //     $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');

        //     $table->integer('quantity'); // Jumlah produk
        //     $table->integer('total_price'); // Total harga
        //     $table->text('proof_of_payment')->nullable(); // Bukti pembayaran

        //     $table->timestamps();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction');
    }
};
