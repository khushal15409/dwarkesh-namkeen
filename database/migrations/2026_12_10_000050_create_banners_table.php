<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Home page hero slides and promo cards. */
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('placement', 10); // hero | promo
            $table->string('image')->nullable();
            $table->string('tone', 10)->default('cream');
            $table->string('link', 255)->nullable();
            foreach (['gu', 'en', 'hi'] as $lang) {
                $table->string("eyebrow_$lang", 60)->nullable();
                $table->string("title_$lang", 160)->nullable();
                $table->text("text_$lang")->nullable();
                $table->text("points_$lang")->nullable();
                $table->string("cta_$lang", 40)->nullable();
            }
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['placement', 'is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
