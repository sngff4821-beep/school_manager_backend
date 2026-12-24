
<?php

use App\Http\Middleware\CheckRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // Role middleware
        $middleware->alias([
            'role' => CheckRole::class,
        ]);

        // API guests should receive JSON instead of a login redirect
        $middleware->redirectGuestsTo(function ($request) {
            return $request->expectsJson() ? null : '/';
        });

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
