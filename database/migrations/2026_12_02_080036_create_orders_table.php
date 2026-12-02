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

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('order_number')->unique();

            $table->string('customer_name');
            $table->string('email');
            $table->string('phone', 30);

            $table->string('address');
            $table->string('barangay');
            $table->string('city');
            $table->string('province');
            $table->string('postal_code', 10);

            $table->text('notes')->nullable();

            $table->decimal('subtotal', 12, 2);
            $table->decimal('shipping_fee', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);

            $table->string('payment_method')->default('cod');
            $table->string('payment_status')->default('unpaid');
            $table->string('status')->default('pending');

            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['payment_status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};