<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('food_claims', function (Blueprint $table) {
            $table->id();

            // Pengguna yang mengklaim makanan
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Makanan yang diklaim
            $table->foreignId('food_listing_id')
                ->constrained('food_listings')
                ->cascadeOnDelete();

            // Jumlah makanan yang diminta
            $table->unsignedInteger('quantity')->default(1);

            // Status klaim
            $table->string('status')->default('pending');

            // Catatan tambahan
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('food_claims');
    }
};