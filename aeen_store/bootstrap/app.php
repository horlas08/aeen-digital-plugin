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
        $middleware->web(append: [
            \App\Http\Middleware\SyncAuthGuards::class,
            \App\Http\Middleware\TrackReferralCode::class,
        ]);
        
        // Redirect unauthenticated web users to storefront login (not /admin/login)
        $middleware->redirectGuestsTo(fn () => route('store.login'));
        // Redirect already-authenticated users away from guest pages
        $middleware->redirectUsersTo(fn () => route('store.index'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
