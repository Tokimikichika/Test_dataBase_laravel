<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/**
 * Консольные маршруты приложения.
 * 
 * Регистрирует простые Artisan команды на основе замыканий.
 * Для более сложных команд рекомендуется создавать отдельные классы в app/Console/Commands.
 */

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Отображает вдохновляющую цитату)))');


