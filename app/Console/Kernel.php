<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

/**
 * Консольное ядро приложения.
 * 
 * Отвечает за регистрацию Artisan команд и настройку расписания задач.
 */
class Kernel extends ConsoleKernel
{
    /**
     * Определение расписания выполнения команд.
     * 
     * Настраивает автоматическое получение данных из API каждый час.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('wb:fetch-all --type=all')
                 ->hourly()
                 ->withoutOverlapping()
                 ->appendOutputTo(storage_path('logs/fetch-api-data.log'));
    }

    /**
     * Регистрация Artisan команд для приложения.
     * 
     * Загружает все команды из директории Commands и подключает консольные маршруты.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}


