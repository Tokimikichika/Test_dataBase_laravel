<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Миграция для создания таблицы stocks
 */
return new class extends Migration
{
    /**
     * Выполнение миграций.
     */
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->string('external_id', 191)->unique();
            $table->string('product_external_id', 191)->nullable();
            $table->string('warehouse')->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('reserved_quantity')->default(0);
            $table->integer('available_quantity')->default(0);
            $table->timestamp('last_update')->nullable();
            $table->text('raw_data')->nullable();
            $table->timestamps();
            
            $table->index('external_id');
            $table->index('product_external_id');
            $table->index('warehouse');
        });
    }

    /**
     * Откат миграций.
     */
    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};


