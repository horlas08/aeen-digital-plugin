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
        if (Auth::guard('web')->check() && !Auth::guard('accounts')->check()) {
            Auth::guard('accounts')->login(Auth::guard('web')->user());
        }

        return $next($request);
    }
}
