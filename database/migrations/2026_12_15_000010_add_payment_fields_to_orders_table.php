<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Online payments (Razorpay): payment state, gateway ids, and the shopper's language for order emails. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_status', 20)->default('pending')->after('payment_method');
            $table->string('razorpay_order_id', 40)->nullable()->unique()->after('payment_status');
            $table->string('razorpay_payment_id', 40)->nullable()->index()->after('razorpay_order_id');
            $table->string('razorpay_refund_id', 40)->nullable()->after('razorpay_payment_id');
            $table->timestamp('paid_at')->nullable()->after('razorpay_refund_id');
            $table->timestamp('refunded_at')->nullable()->after('paid_at');
            $table->string('locale', 5)->default('gu')->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['razorpay_order_id']);
            $table->dropIndex(['razorpay_payment_id']);
            $table->dropColumn(['payment_status', 'razorpay_order_id', 'razorpay_payment_id', 'razorpay_refund_id', 'paid_at', 'refunded_at', 'locale']);
        });
    }
};
