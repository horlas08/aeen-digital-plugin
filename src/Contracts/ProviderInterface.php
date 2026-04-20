<?php

namespace AeenDigital\DigitalServices\Contracts;

use AeenDigital\DigitalServices\DTOs\BalanceData;
use AeenDigital\DigitalServices\DTOs\TransactionData;

interface ProviderInterface
{
    /**
     * Domain accessors.
     */
    public function airtime(): \AeenDigital\DigitalServices\Contracts\Domains\AirtimeInterface;
    public function giftcards(): \AeenDigital\DigitalServices\Contracts\Domains\GiftCardInterface;
    public function utility(): \AeenDigital\DigitalServices\Contracts\Domains\UtilityInterface;
    public function esim(): \AeenDigital\DigitalServices\Contracts\Domains\EsimInterface;
}
