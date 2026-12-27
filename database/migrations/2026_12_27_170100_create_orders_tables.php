<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->string('customer_name');
            $table->string('phone', 30);
            $table->string('delivery_type', 20);
            $table->text('address')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->string('payment_method', 20)->default('cash');
            $table->string('payment_status', 20)->default('pending')->index();
            $table->string('payment_provider', 50)->nullable();
            $table->string('payment_reference', 100)->nullable()->unique();
            $table->timestamp('payment_paid_at')->nullable();
            $table->decimal('total', 12, 2);
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('productName');
            $table->unsignedInteger('quantity');
            $table->decimal('unitPrice', 12, 2);
            $table->decimal('lineTotal', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
