<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

/**
 * Класс обработчик исключений приложения.
 * 
 * Отвечает за логирование и отображение ошибок,
 * а также определяет правила обработки различных типов исключений.
 */
class Handler extends ExceptionHandler
{
    /**
     * Список полей, которые никогда не сохраняются в сессии при ошибках валидации.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Регистрация обработчиков исключений для приложения.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            // Здесь можно добавить кастомную обработку исключений
        });
    }
}

