<?php

use App\Http\Middleware\EnsureRegistrationOpen;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsRegistrar;
use App\Http\Middleware\IsStudent;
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
        $middleware->alias([
            'student' => IsStudent::class,
            'registrar' => IsRegistrar::class,
            'admin' => IsAdmin::class,
            'registration.open' => EnsureRegistrationOpen::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
