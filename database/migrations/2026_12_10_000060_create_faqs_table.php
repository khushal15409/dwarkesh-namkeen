<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Questions shown on the contact page. */
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            foreach (['gu', 'en', 'hi'] as $lang) {
                $table->string("question_$lang", 200)->nullable();
                $table->text("answer_$lang")->nullable();
            }
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
