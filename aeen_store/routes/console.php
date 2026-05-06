<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::command('app:notify-abandoned-carts')->hourly();

// ✅ Daily catalog sync at 3am to pull in new products & pricing from all providers
Schedule::command('store:sync-catalog')
    ->dailyAt('03:00')
    ->withoutOverlapping()
    ->runInBackground()
    ->appendOutputTo(storage_path('logs/catalog-sync.log'));

// ✅ Check provider balances every 6 hours — alert admin if any drop below $50
Schedule::command('store:check-balances --threshold=50')
    ->everySixHours()
    ->withoutOverlapping()
    ->runInBackground();

// ✅ Clean up old search histories (> 90 days) weekly
Schedule::call(function () {
    \App\Models\SearchHistory::where('created_at', '<', now()->subDays(90))->delete();
})->weekly()->description('Purge old search histories');
