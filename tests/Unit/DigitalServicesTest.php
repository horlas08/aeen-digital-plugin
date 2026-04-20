<?php

namespace AeenDigital\DigitalServices\Tests\Unit;

use AeenDigital\DigitalServices\Tests\TestCase;
use AeenDigital\DigitalServices\Facades\DigitalService;
use AeenDigital\DigitalServices\Drivers\Wupex\WupexDriver;
use AeenDigital\DigitalServices\Drivers\YouGotaGift\YouGotaGiftDriver;
use AeenDigital\DigitalServices\Drivers\EsimAccess\EsimAccessDriver;
use AeenDigital\DigitalServices\Drivers\Reloadly\ReloadlyDriver;
use AeenDigital\DigitalServices\Contracts\Domains\GiftCardInterface;
use AeenDigital\DigitalServices\Contracts\Domains\EsimInterface;
use AeenDigital\DigitalServices\Contracts\Domains\AirtimeInterface;

class DigitalServicesTest extends TestCase
{
    protected function getEnvironmentSetUp($app)
    {
        parent::getEnvironmentSetUp($app);

        config()->set('digital-services.providers.wupex', ['api_key' => 'key', 'merchant_code' => 'merch']);
        config()->set('digital-services.providers.yougotagift', ['api_key' => 'key', 'api_secret' => 'secret']);
        config()->set('digital-services.providers.esimaccess', ['access_code' => 'code', 'secret_key' => 'secret']);
    }

    /** @test */
    public function it_resolves_the_wupex_driver()
    {
        $driver = DigitalService::driver('wupex');
        $this->assertInstanceOf(WupexDriver::class, $driver);
        $this->assertInstanceOf(GiftCardInterface::class, $driver->giftcards());
    }

    /** @test */
    public function it_resolves_the_yougotagift_driver()
    {
        $driver = DigitalService::driver('yougotagift');
        $this->assertInstanceOf(YouGotaGiftDriver::class, $driver);
        $this->assertInstanceOf(GiftCardInterface::class, $driver->giftcards());
    }

    /** @test */
    public function it_resolves_the_esimaccess_driver()
    {
        $driver = DigitalService::driver('esimaccess');
        $this->assertInstanceOf(EsimAccessDriver::class, $driver);
        $this->assertInstanceOf(EsimInterface::class, $driver->esim());
    }

    /** @test */
    public function it_resolves_the_reloadly_driver()
    {
        $driver = DigitalService::driver('reloadly');
        $this->assertInstanceOf(ReloadlyDriver::class, $driver);
        $this->assertInstanceOf(AirtimeInterface::class, $driver->airtime());
    }

    /** @test */
    public function it_throws_exception_for_unsupported_domains()
    {
        $this->expectException(\AeenDigital\DigitalServices\Exceptions\DigitalServiceException::class);
        DigitalService::driver('wupex')->airtime();
    }
}
