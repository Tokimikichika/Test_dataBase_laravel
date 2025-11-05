<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Миграция для создания таблицы sales
 */
return new class extends Migration
{
    /**
     * Выполнение миграций.
     */
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('external_id', 191)->unique();
            $table->string('product_external_id', 191)->nullable();
            $table->string('order_external_id', 191)->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->integer('quantity')->default(0);
            $table->decimal('total_amount', 10, 2)->nullable();
            $table->decimal('commission', 10, 2)->nullable();
            $table->timestamp('sale_date')->nullable();
            $table->text('raw_data')->nullable();
            $table->timestamps();
            
            $table->index('external_id');
            $table->index('product_external_id');
            $table->index('order_external_id');
            $table->index('sale_date');
        });
    }

    /**
     * Откат миграций.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};


