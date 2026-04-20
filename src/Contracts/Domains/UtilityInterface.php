<?php

namespace AeenDigital\DigitalServices\Contracts\Domains;

use AeenDigital\DigitalServices\DTOs\BalanceData;
use AeenDigital\DigitalServices\DTOs\TransactionData;

interface UtilityInterface
{
    /**
     * Get the balance for the utility domain.
     */
    public function getBalance(): BalanceData;

    /**
     * Get the list of support billers (Electricity, Water, etc.).
     */
    public function getBillers(?string $type = null, ?string $country = null): array;

    /**
     * Verify a subscriber details for a specific biller.
     */
    public function verifySubscriber(string $billerId, string $accountNumber): array;

    /**
     * Pay a utility bill.
     */
    public function pay(array $payload): TransactionData;
}
