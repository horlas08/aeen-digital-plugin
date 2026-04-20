<?php

namespace AeenDigital\DigitalServices\Drivers\Reloadly;

use AeenDigital\DigitalServices\Drivers\AbstractProvider;
use AeenDigital\DigitalServices\Contracts\Domains\AirtimeInterface;
use AeenDigital\DigitalServices\Contracts\Domains\GiftCardInterface;
use AeenDigital\DigitalServices\Contracts\Domains\UtilityInterface;
use AeenDigital\DigitalServices\Drivers\Reloadly\ReloadlyAirtime;
use AeenDigital\DigitalServices\Drivers\Reloadly\ReloadlyGiftCards;
use AeenDigital\DigitalServices\Drivers\Reloadly\ReloadlyUtility;

class ReloadlyDriver extends AbstractProvider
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
}
