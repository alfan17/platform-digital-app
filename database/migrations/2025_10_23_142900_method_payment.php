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
        Schema::create('method_payments', function (Blueprint $table) {
            $table->id();
            $table->string('bank')->nullable(); // Nama bank
            $table->string('owner_name')->nullable(); // Nama lengkap bank
            $table->string('no_rekening')->nullable(); // Nomor rekening bank
            $table->decimal('tax', 10, 2)->default(0); // Pajak dalam persen atau nominal
            $table->decimal('fee', 10, 2)->default(0); // Biaya transaksi
            $table->decimal('kode_unik', 10, 2)->default(0); // Biaya transaksi
            // $table->string('kode_unik')->nullable(); // Kode unik transaksi
            $table->text('description')->nullable(); // Deskripsi metode pembayaran
            $table->boolean('is_active')->default(true); // Status aktif/tidak aktif
            $table->string('logo')->nullable(); // Logo bank atau metode pembayaran

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('method_payments');
    }
};
