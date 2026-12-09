<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('slug', 80)->unique();
            $table->string('name_gu', 120);
            $table->string('name_en', 120);
            $table->string('name_hi', 120)->nullable();
            // Prices are whole rupees per KG; pack prices are worked out from these.
            $table->unsignedInteger('price_per_kg');
            $table->unsignedInteger('mrp_per_kg');
            $table->json('weights');  // pack sizes in grams, e.g. [250, 500, 1000]
            $table->json('stock');    // packs in stock per weight, e.g. {"250": 40}
            $table->string('image')->nullable();
            $table->boolean('is_offer')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
