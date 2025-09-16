<?php

use Illuminate\Foundation\Application;
use App\Http\Middleware\Verify2FAMiddleware;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Register a custom middleware group called "twofactor"
        $middleware->group('twofactor', [
            \App\Http\Middleware\Verify2FAMiddleware::class,
        ]);

        // Optional: Alias it as a single route middleware too
        $middleware->alias([
            '2fa' => \App\Http\Middleware\Verify2FAMiddleware::class,
        ]);
    })
    ->withMiddleware(function (Middleware $middleware) {
        //
        $middleware->alias(['preventBackHistory'=>\App\Http\Middleware\PreventBackHistory::class,]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
