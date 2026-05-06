<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \TomatoPHP\FilamentEcommerce\Models\Order::updated(function ($order) {
            $becamePaid = $order->wasChanged('is_payed') && $order->is_payed;
            $statusMarkedPaid = $order->wasChanged('status') && $order->status === 'paid';

            if ($becamePaid || $statusMarkedPaid) {
                \App\Jobs\FulfillDigitalOrder::dispatch($order);
            }
        });
    }
}
