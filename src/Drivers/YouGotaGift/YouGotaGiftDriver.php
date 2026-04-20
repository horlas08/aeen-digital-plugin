<?php

namespace AeenDigital\DigitalServices\Drivers\YouGotaGift;

use AeenDigital\DigitalServices\Drivers\AbstractProvider;
use AeenDigital\DigitalServices\Contracts\Domains\GiftCardInterface;
use AeenDigital\DigitalServices\Drivers\YouGotaGift\YouGotaGiftGiftCards;

class YouGotaGiftDriver extends AbstractProvider
{
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    /**
     * Get the Gift Cards domain.
     */
    public function giftcards(): GiftCardInterface
    {
        return new YouGotaGiftGiftCards($this->config);
    }
}
