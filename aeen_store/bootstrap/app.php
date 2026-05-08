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

        // Only redirect unauthenticated storefront users to the storefront login.
        // Admin panel (/admin/*) handles its own auth redirects via Filament.
        $middleware->redirectGuestsTo(function (\Illuminate\Http\Request $request) {
            if ($request->is('admin') || $request->is('admin/*')) {
                return null; // Let Filament handle it
            }
            return route('store.login');
        });

        // Only redirect already-authenticated storefront users away from guest pages.
        // Admin panel users must not be bounced to the storefront.
        $middleware->redirectUsersTo(function (\Illuminate\Http\Request $request) {
            if ($request->is('admin') || $request->is('admin/*')) {
                return null; // Let Filament handle it
            }
            return route('store.index');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
