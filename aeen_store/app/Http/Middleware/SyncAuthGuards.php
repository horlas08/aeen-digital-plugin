<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class SyncAuthGuards
{
    public function handle(Request $request, Closure $next): Response
    {
        // Skip the admin panel — Filament manages its own auth session.
        // Running guard syncs on admin routes can corrupt the CSRF/session state.
        if ($request->is('admin') || $request->is('admin/*')) {
            return $next($request);
        }

        if (Auth::guard('web')->check() && !Auth::guard('accounts')->check()) {
            Auth::guard('accounts')->login(Auth::guard('web')->user());
        }

        return $next($request);
    }
}
