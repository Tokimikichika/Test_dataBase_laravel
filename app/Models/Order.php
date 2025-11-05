<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Модель заказа.
 * 
 * Представляет заказ из WB API со всеми деталями заказа,
 * информацией о клиенте и статусе доставки.
 */
class Order extends Model
{
    use HasFactory;

    /**
     * Атрибуты, доступные для массового заполнения.
     *
     * @var array<string>
     */
    protected $fillable = [
        'external_id',
        'order_number',
        'total_amount',
        'status',
        'customer_name',
        'customer_phone',
        'customer_email',
        'delivery_address',
        'order_date',
        'items',
        'raw_data',
    ];

    /**
     * Приведение типов атрибутов.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'items' => 'array',
        'raw_data' => 'array',
        'total_amount' => 'decimal:2',
        'order_date' => 'datetime',
    ];
}


