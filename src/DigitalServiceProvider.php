<?php

namespace AeenDigital\DigitalServices;

use AeenDigital\DigitalServices\Managers\DigitalServiceManager;
use Illuminate\Support\ServiceProvider;

class DigitalServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/digital-services.php', 'digital-services'
        );

        $this->app->singleton('digital-service', function ($app) {
            return new DigitalServiceManager($app);
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/digital-services.php' => config_path('digital-services.php'),
            ], 'config');
        }
    }
}
