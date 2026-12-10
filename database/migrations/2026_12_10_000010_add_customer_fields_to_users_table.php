<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Storefront customers: phone, one saved address, their cart and wishlist, and a block switch for the admin. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 10)->nullable()->index()->after('email');
            $table->text('address')->nullable()->after('phone');
            $table->string('pincode', 6)->nullable()->after('address');
            $table->json('cart')->nullable()->after('pincode');
            $table->json('wishlist')->nullable()->after('cart');
            $table->timestamp('blocked_at')->nullable()->after('wishlist');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['phone']);
            $table->dropColumn(['phone', 'address', 'pincode', 'cart', 'wishlist', 'blocked_at']);
        });
    }
};
