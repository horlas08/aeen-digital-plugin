<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Cookie;

class TrackReferralCode
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->has('ref')) {
            $refCode = $request->get('ref');
            
            // Increment counter
            \TomatoPHP\FilamentEcommerce\Models\ReferralCode::where('code', $refCode)
                ->where('is_activated', true)
                ->increment('counter');

            // Store referral code in cookie for 30 days
            Cookie::queue('referral_code', $refCode, 60 * 24 * 30);
        }

        return $next($request);
    }
}
