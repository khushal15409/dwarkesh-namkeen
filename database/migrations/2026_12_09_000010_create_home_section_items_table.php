<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Which products appear in each home page section, in order.
        Schema::create('home_section_items', function (Blueprint $table) {
            $table->id();
            $table->string('section', 20);
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('position');
            $table->timestamps();

            $table->unique(['section', 'product_id']);
            $table->index(['section', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_section_items');
    }
};
