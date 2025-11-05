<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Миграция для создания таблицы products
 */
return new class extends Migration
{
    /**
     * Выполнение миграций.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('external_id', 191)->unique();
            $table->string('name', 191);
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->integer('quantity')->default(0);
            $table->string('barcode')->nullable();
            $table->string('article')->nullable();
            $table->string('brand')->nullable();
            $table->string('category')->nullable();
            $table->text('images')->nullable();
            $table->text('raw_data')->nullable();
            $table->timestamps();
            
            $table->index('external_id');
            $table->index('article');
        });
    }

    /**
     * Откат миграций.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};


