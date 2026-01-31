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
        Schema::create('screenings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('link_fans_page')->nullable();
            $table->string('link_website')->nullable();
            $table->string('link_gdrive')->nullable();
            $table->json('description')->nullable(); // Multiple descriptions
            $table->json('foto')->nullable(); // Multiple photos
            $table->enum('status', ['review', 'rejected', 'approve'])->default('review');
            $table->text('admin_notes')->nullable(); // Catatan revisi dari admin
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('screenings');
    }
};
