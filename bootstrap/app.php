<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\inventory\AuthedAdmin;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // $middleware->append(AuthedAdmin::class);
        $middleware->alias([
            'authedUser'=> \App\Http\Middleware\authedUser::class,
            'unAuthedUser'=> \App\Http\Middleware\unAuthedUser::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
