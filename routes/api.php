<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * API маршруты приложения.
 * 
 * Здесь регистрируются маршруты для API.
 * Все маршруты автоматически применяют middleware группу "api",
 * имеют префикс "/api" и ограничение по частоте запросов.
 */

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

