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
        // Register middleware aliases here
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'paid' => \App\Http\Middleware\EnsurePayment::class, // ðŸ‘ˆ NEW
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'superResellerOrStaff85' => \App\Http\Middleware\SuperResellerOrStaff85::class,
    ]);
})

    ->create();
