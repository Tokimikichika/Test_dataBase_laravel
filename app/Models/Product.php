<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Модель товара.
 * 
 * Представляет товар из каталога WB со всеми характеристиками:
 * название, описание, цена, артикул, бренд, категория и изображения.
 */
class Product extends Model
{
    use HasFactory;

    /**
     * Атрибуты, доступные для массового заполнения.
     *
     * @var array<string>
     */
    protected $fillable = [
        'external_id',
        'name',
        'description',
        'price',
        'quantity',
        'barcode',
        'article',
        'brand',
        'category',
        'images',
        'raw_data',
    ];

    /**
     * Приведение типов атрибутов.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'images' => 'array',
        'raw_data' => 'array',
        'price' => 'decimal:2',
    ];
}


