<?php

namespace AeenDigital\DigitalServices\Tests;

use AeenDigital\DigitalServices\DigitalServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            DigitalServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        config()->set('digital-services.default', 'reloadly');
        config()->set('digital-services.providers.reloadly', [
            'client_id' => 'test-id',
            'client_secret' => 'test-secret',
            'sandbox' => true,
        ]);
    }
}
