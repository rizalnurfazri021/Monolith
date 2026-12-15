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
                ->constrained('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->string('order_code', 40)->unique();
            $table->timestamp('order_date')->useCurrent();
            $table->decimal('total_amount', 12, 2);
            $table->string('status', 30)->default('pending');
            $table->string('payment_method', 40);
            $table->string('payment_status', 30)->default('unpaid');
            $table->string('shipping_name', 120);
            $table->string('shipping_phone', 40);
            $table->text('shipping_address');
            $table->text('notes')->nullable();
            $table->boolean('stock_restored')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
