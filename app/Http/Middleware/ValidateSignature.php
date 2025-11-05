<?php

namespace App\Http\Middleware;

use Illuminate\Routing\Middleware\ValidateSignature as Middleware;

/**
 * Middleware для валидации подписанных URL.
 * 
 * Проверяет подпись URL для защиты от подделки ссылок.
 * Полезно для временных ссылок (например, сброс пароля, подтверждение email).
 */
class ValidateSignature extends Middleware
{
    /**
     * Список параметров query string, которые следует игнорировать при проверке подписи.
     *
     * @var array<int, string>
     */
    protected $except = [
        // 'fbclid',           // Facebook click ID
        // 'utm_campaign',     // UTM параметры для аналитики
        // 'utm_content',
        // 'utm_medium',
        // 'utm_source',
        // 'utm_term',
    ];
}

