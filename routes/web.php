<?php

use Illuminate\Support\Facades\Route;

/**
 * Веб-маршруты приложения.
 * 
 * Здесь регистрируются маршруты для веб-интерфейса.
 * Все маршруты автоматически применяют middleware группу "web".
 */

Route::get('/', function () {
    return view('welcome');
});


