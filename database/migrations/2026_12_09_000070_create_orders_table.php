<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20)->unique();
            // Sent by the checkout page so a repeated submit returns the same order instead of a second one.
            $table->string('idempotency_key', 64)->unique();
            $table->string('status', 20)->default('new');
            $table->string('customer_name', 120);
            $table->string('customer_phone', 15);
            $table->string('customer_email', 150)->nullable();
            $table->text('address');
            $table->string('pincode', 6);
            $table->text('notes')->nullable();
            $table->string('payment_method', 20)->default('cod');
            // Whole rupees, worked out on the server.
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('delivery_charge');
            $table->unsignedInteger('total');
            $table->timestamp('restocked_at')->nullable(); // set when a cancel put the stock back
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
