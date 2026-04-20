<?php

namespace AeenDigital\DigitalServices\Drivers;

use AeenDigital\DigitalServices\Contracts\ProviderInterface;
use AeenDigital\DigitalServices\Contracts\Domains\AirtimeInterface;
use AeenDigital\DigitalServices\Contracts\Domains\EsimInterface;
use AeenDigital\DigitalServices\Contracts\Domains\GiftCardInterface;
use AeenDigital\DigitalServices\Contracts\Domains\UtilityInterface;
use AeenDigital\DigitalServices\Exceptions\DigitalServiceException;

abstract class AbstractProvider implements ProviderInterface
{
    public function airtime(): AirtimeInterface
    {
        throw DigitalServiceException::unsupportedDomain('Airtime', static::class);
    }

    public function giftcards(): GiftCardInterface
    {
        throw DigitalServiceException::unsupportedDomain('Gift Cards', static::class);
    }

    public function utility(): UtilityInterface
    {
        throw DigitalServiceException::unsupportedDomain('Utility', static::class);
    }

    public function esim(): EsimInterface
    {
        throw DigitalServiceException::unsupportedDomain('eSIM', static::class);
    }
}
