<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Модель лога API запросов.
 * 
 * Сохраняет информацию о каждом запросе к WB API:
 * endpoint, параметры, статус ответа, время выполнения и количество обработанных записей.
 */
class ApiLog extends Model
{
    use HasFactory;

    /**
     * Атрибуты, доступные для массового заполнения.
     *
     * @var array<string>
     */
    protected $fillable = [
        'endpoint',
        'method',
        'status_code',
        'request_params',
        'response_body',
        'error_message',
        'records_processed',
        'started_at',
        'finished_at',
        'duration_ms',
    ];

    /**
     * Приведение типов атрибутов.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];
}


