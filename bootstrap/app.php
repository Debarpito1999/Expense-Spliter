<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // No custom Sanctum aliases needed for bearer-token API mode.
        // Sanctum's auth:sanctum middleware will be applied directly on routes.
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
