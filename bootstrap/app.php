<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php', // ← Registra las rutas de la API de Sanctum
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Aquí puedes registrar middlewares globales si lo necesitas más adelante
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Aquí puedes personalizar las respuestas de error globales
    })->create();