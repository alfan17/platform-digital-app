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
        Schema::create('mutations', function (Blueprint $table) {
            $table->id(); // BIGINT AUTO_INCREMENT PRIMARY KEY

            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // BIGINT dengan foreign key ke users

            $table->enum('type', ['credit', 'debit']); // ENUM('credit', 'debit')

            $table->decimal('amount', 15, 2); // DECIMAL(15,2)

            $table->decimal('previous_balance', 15, 2); // DECIMAL(15,2)

            $table->decimal('new_balance', 15, 2); // DECIMAL(15,2)

            $table->text('description')->nullable(); // TEXT

            $table->timestamps(); // TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutations');
    }
};
