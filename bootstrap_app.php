<?php
/**
 * Untuk Laravel 11 — letakkan di bootstrap/app.php
 * Untuk Laravel 10 — daftarkan di app/Http/Kernel.php (lihat blok komentar di bawah)
 */

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Daftarkan alias middleware 'role'
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();


/*
|--------------------------------------------------------------------------
| Laravel 10 — app/Http/Kernel.php
|--------------------------------------------------------------------------
| Tambahkan di $routeMiddleware atau $middlewareAliases:
|
|   'role' => \App\Http\Middleware\RoleMiddleware::class,
|
*/
