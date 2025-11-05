<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Модель остатков на складе.
 * 
 * Представляет информацию о наличии товаров на складах WB,
 * включая общее количество, зарезервированное и доступное.
 */
class Stock extends Model
{
    use HasFactory;

    /**
     * Атрибуты, доступные для массового заполнения.
     *
     * @var array<string>
     */
    protected $fillable = [
        'external_id',
        'product_external_id',
        'warehouse',
        'quantity',
        'reserved_quantity',
        'available_quantity',
        'last_update',
        'raw_data',
    ];

    /**
     * Приведение типов атрибутов.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'raw_data' => 'array',
        'last_update' => 'datetime',
    ];
}


