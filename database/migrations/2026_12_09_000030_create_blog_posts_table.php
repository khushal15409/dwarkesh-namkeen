<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('title_gu', 160);
            $table->string('title_en', 160);
            $table->string('title_hi', 160)->nullable();
            $table->string('excerpt_gu', 400);
            $table->string('excerpt_en', 400);
            $table->string('excerpt_hi', 400)->nullable();
            // Paragraphs separated by blank lines.
            $table->text('body_gu');
            $table->text('body_en');
            $table->text('body_hi')->nullable();
            $table->string('tag_gu', 40);
            $table->string('tag_en', 40);
            $table->string('tag_hi', 40)->nullable();
            $table->string('image')->nullable();
            $table->date('published_on');
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['is_published', 'published_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};
