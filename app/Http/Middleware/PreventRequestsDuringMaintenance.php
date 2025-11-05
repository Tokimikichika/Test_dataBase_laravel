<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as Middleware;

/**
 * Middleware для блокировки запросов в режиме обслуживания.
 * 
 * Предотвращает доступ к приложению во время технического обслуживания,
 * за исключением указанных URI.
 */
class PreventRequestsDuringMaintenance extends Middleware
{
    /**
     * URI, которые должны быть доступны в режиме обслуживания.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Например: '/api/health-check'
    ];
}

