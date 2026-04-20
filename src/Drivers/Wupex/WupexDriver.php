<?php

namespace AeenDigital\DigitalServices\Drivers\Wupex;

use AeenDigital\DigitalServices\Drivers\AbstractProvider;
use AeenDigital\DigitalServices\Contracts\Domains\GiftCardInterface;
use AeenDigital\DigitalServices\Drivers\Wupex\WupexGiftCards;

class WupexDriver extends AbstractProvider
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
        return new WupexGiftCards($this->config);
    }

    // Other generic ProviderInterface methods can go here or be routed.
    public function getBalance(): array
    {
        return ['giftcards' => $this->giftcards()->getBalance()];
    }
}
