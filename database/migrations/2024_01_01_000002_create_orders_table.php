<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Миграция для создания таблицы orders
 */
return new class extends Migration
{
    /**
     * Выполнение миграций.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('external_id', 191)->unique();
            $table->string('order_number', 191)->nullable();
            $table->decimal('total_amount', 10, 2)->nullable();
            $table->string('status')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->string('customer_email')->nullable();
            $table->text('delivery_address')->nullable();
            $table->timestamp('order_date')->nullable();
            $table->text('items')->nullable();
            $table->text('raw_data')->nullable();
            $table->timestamps();
            
            $table->index('external_id');
            $table->index('order_number');
            $table->index('status');
            $table->index('order_date');
        });
    }

    /**
     * Откат миграций.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};


