<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withMiddleware(function (Middleware $middleware) {
        // Middleware globales si quieres
        // $middleware->append(\App\Http\Middleware\EncryptCookies::class);
    
        // 👇 Aquí agregamos tu middleware personalizado como alias
        $middleware->alias([
            'api.token' => \App\Http\Middleware\ApiTokenMiddleware::class,
        ]);
    })    
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
    
