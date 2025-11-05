<?php

namespace App\Http\Middleware;

use Illuminate\Cookie\Middleware\EncryptCookies as Middleware;

/**
 * Middleware для шифрования cookies.
 * 
 * Автоматически шифрует все cookies, кроме указанных в исключениях.
 */
class EncryptCookies extends Middleware
{
    /**
     * Список названий cookies, которые не должны шифроваться.
     *
     * @var array<int, string>
     */
    protected $except = [
    ];
}

