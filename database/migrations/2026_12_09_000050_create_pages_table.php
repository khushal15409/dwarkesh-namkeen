<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The fixed storefront pages (about + four policies). Content is plain text per language, never HTML.
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 30)->unique();
            $table->string('title_gu', 120);
            $table->string('title_en', 120);
            $table->string('title_hi', 120)->nullable();
            // About: {lead, intro, body, values[4], note}. Policy: {points[], note}.
            $table->json('content_gu');
            $table->json('content_en');
            $table->json('content_hi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
