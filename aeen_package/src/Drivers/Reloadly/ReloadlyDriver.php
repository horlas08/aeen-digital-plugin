<?php

namespace AeenDigital\DigitalServices\Drivers\Reloadly;

use AeenDigital\DigitalServices\Drivers\AbstractProvider;
use AeenDigital\DigitalServices\Contracts\Domains\AirtimeInterface;
use AeenDigital\DigitalServices\Contracts\Domains\GiftCardInterface;
use AeenDigital\DigitalServices\Contracts\Domains\UtilityInterface;
use AeenDigital\DigitalServices\Drivers\Reloadly\ReloadlyAirtime;
use AeenDigital\DigitalServices\Drivers\Reloadly\ReloadlyGiftCards;
use AeenDigital\DigitalServices\Drivers\Reloadly\ReloadlyUtility;
use AeenDigital\DigitalServices\Ecommerce\Contracts\EcommerceProviderInterface;
use AeenDigital\DigitalServices\DTOs\ProductData;

class ReloadlyDriver extends AbstractProvider implements EcommerceProviderInterface
{
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function airtime(): AirtimeInterface
    {
        return new ReloadlyAirtime($this->config);
    }

    public function giftcards(): GiftCardInterface
    {
        return new ReloadlyGiftCards($this->config);
    }

    public function utility(): UtilityInterface
    {
        return new ReloadlyUtility($this->config);
    }

    public function listCatalog(): array
    {
        return [
            new ProductData('reloadly-air-1', 'MTN Nigeria Airtime $10', 10.00, 'USD', 'airtime', true, ['domain' => 'airtime'], []),
            new ProductData('reloadly-air-2', 'Airtel Nigeria Airtime $20', 20.00, 'USD', 'airtime', true, ['domain' => 'airtime'], []),
            new ProductData('reloadly-gc-1', 'Amazon US Gift Card $50', 50.00, 'USD', 'giftcards', true, ['domain' => 'giftcards'], []),
            new ProductData('reloadly-gc-2', 'iTunes US Gift Card $25', 25.00, 'USD', 'giftcards', true, ['domain' => 'giftcards'], []),
            new ProductData('reloadly-esim-1', 'Global eSIM 5GB', 15.00, 'USD', 'esim', true, ['domain' => 'esim'], []),
            new ProductData('reloadly-esim-2', 'Europe eSIM 10GB', 25.00, 'USD', 'esim', true, ['domain' => 'esim'], []),
            new ProductData('reloadly-util-1', 'Ikeja Electric $30', 30.00, 'USD', 'utility', true, ['domain' => 'utility'], []),
        ];
    }
}
