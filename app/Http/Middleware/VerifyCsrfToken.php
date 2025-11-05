<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

/**
 * Middleware для проверки CSRF токена.
 * 
 * Защищает приложение от межсайтовой подделки запросов (CSRF атак).
 * Проверяет наличие валидного CSRF токена в POST, PUT, PATCH, DELETE запросах.
 */
class VerifyCsrfToken extends Middleware
{
    /**
     * URI, которые должны быть исключены из проверки CSRF.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Например: '/api/*', '/webhook/*'
    ];
}

