<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

/**
 * Middleware для проверки аутентификации пользователя.
 * 
 * Проверяет, авторизован ли пользователь перед доступом к защищенным маршрутам.
 */
class Authenticate extends Middleware
{
    /**
     * Получить путь для перенаправления неаутентифицированного пользователя.
     * 
     * @param Request $request Входящий HTTP запрос
     * @return string|null URL для перенаправления или null для API запросов
     */
    protected function redirectTo(Request $request): ?string
    {
        return $request->expectsJson() ? null : route('login');
    }
}

