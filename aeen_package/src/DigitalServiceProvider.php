<?php

namespace AeenDigital\DigitalServices;

use AeenDigital\DigitalServices\Ecommerce\DigitalProductCatalog;
use AeenDigital\DigitalServices\Ecommerce\OrderFulfiller;
use AeenDigital\DigitalServices\Managers\DigitalServiceManager;
use Illuminate\Support\ServiceProvider;
use Psr\Log\LoggerInterface;

class DigitalServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/digital-services.php', 'digital-services'
        );

        $this->mergeConfigFrom(
            __DIR__ . '/../config/digital-services-ecommerce.php', 'digital-services-ecommerce'
        );

        $this->app->singleton('digital-service', function ($app) {
            return new DigitalServiceManager($app);
        });

        $this->app->singleton(DigitalProductCatalog::class, function ($app) {
            return new DigitalProductCatalog(
                $app->make('digital-service'),
                $app->make(LoggerInterface::class),
            );
        });

        $this->app->singleton(OrderFulfiller::class, function ($app) {
            return new OrderFulfiller(
                $app->make('digital-service'),
                $app->make(LoggerInterface::class),
            );
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/digital-services.php' => config_path('digital-services.php'),
            ], 'config');

            $this->publishes([
                __DIR__ . '/../config/digital-services-ecommerce.php' => config_path('digital-services-ecommerce.php'),
            ], 'digital-services-ecommerce-config');
        }
    }
}
