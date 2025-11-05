<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Модель продажи.
 * 
 * Представляет совершенную продажу товара через WB,
 * включая цену, комиссию и связь с заказом.
 */
class Sale extends Model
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
        'order_external_id',
        'price',
        'quantity',
        'total_amount',
        'commission',
        'sale_date',
        'raw_data',
    ];

    /**
     * Приведение типов атрибутов.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'raw_data' => 'array',
        'price' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'commission' => 'decimal:2',
        'sale_date' => 'datetime',
    ];
}


