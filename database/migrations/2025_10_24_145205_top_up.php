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
        Schema::create('top_ups', function (Blueprint $table) {
            $table->id();

            // Relasi dengan User
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Informasi Top Up
            $table->string('transaction_id')->unique(); // ID transaksi unik
            $table->decimal('amount', 15, 2); // Jumlah top up

            $table->decimal('total_amount', 15, 2); // Jumlah total top up

            // Method Payment
            $table->foreignId('method_payment_id')->nullable()->constrained()->onDelete('set null');
            // Status dan Proses
            $table->enum('payment_status', ['pending', 'success', 'expired'])->default('pending');

            $table->timestamp('expired_at')->nullable(); // Waktu kadaluarsa

            // Audit Trail
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null'); // Admin yang memproses

            $table->text('proof_of_payment')->nullable(); // Bukti pembayaran

            $table->string('ip_address')->nullable(); // IP address user

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('top_ups');
    }
};
