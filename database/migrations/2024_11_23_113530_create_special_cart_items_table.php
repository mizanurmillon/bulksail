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
        Schema::create('special_cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('special_cart_id')->constrained('special_carts')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products');
            $table->json('value')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('special_cart_items');
    }
};
