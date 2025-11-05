<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware для перенаправления аутентифицированных пользователей.
 * 
 * Если пользователь уже авторизован, перенаправляет его на домашнюю страницу.
 * Используется на страницах входа/регистрации для предотвращения повторного доступа.
 */
class RedirectIfAuthenticated
{
    /**
     * Обработка входящего запроса.
     *
     * @param Request $request Входящий HTTP запрос
     * @param Closure $next Следующий middleware в цепочке
     * @param string ...$guards Список guard'ов для проверки (по умолчанию: web)
     * @return Response HTTP ответ
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                return redirect('/');
            }
        }

        return $next($request);
    }
}

