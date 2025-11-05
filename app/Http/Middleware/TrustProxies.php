<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

/**
 * Middleware для настройки доверенных прокси-серверов.
 * 
 * Определяет, каким прокси-серверам можно доверять при работе за балансировщиком нагрузки
 * или reverse proxy (например, Nginx, Cloudflare, AWS ELB).
 */
class TrustProxies extends Middleware
{
    /**
     * Список доверенных прокси-серверов для этого приложения.
     *
     * @var array<int, string>|string|null
     */
    protected $proxies;

    /**
     * Заголовки, которые используются для определения прокси.
     *
     * @var int
     */
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_AWS_ELB;
}

