<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\TrimStrings as Middleware;

/**
 * Middleware для обрезки пробелов в строках запроса.
 * 
 * Автоматически удаляет пробелы в начале и конце всех строковых значений,
 * за исключением указанных полей.
 */
class TrimStrings extends Middleware
{
    /**
     * Список названий полей, которые не должны обрезаться.
     *
     * @var array<int, string>
     */
    protected $except = [
        'current_password',
        'password',
        'password_confirmation',
    ];
}

