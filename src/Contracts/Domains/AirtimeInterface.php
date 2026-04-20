<?php

namespace AeenDigital\DigitalServices\Contracts\Domains;

use AeenDigital\DigitalServices\DTOs\BalanceData;
use AeenDigital\DigitalServices\DTOs\TransactionData;

interface AirtimeInterface
{
    /**
     * Get the balance for the airtime domain.
     */
    public function getBalance(): BalanceData;

    /**
     * Get the list of supported countries.
     */
    public function getCountries(): array;

    /**
     * Get the list of operators, optionally filtered by country.
     */
    public function getOperators(?string $country = null): array;

    /**
     * Auto-detect operator for a phone number.
     */
    public function autoDetectOperator(string $phone, string $countryCode): array;

    /**
     * Get promotions/discounts for operators.
     */
    public function getPromotions(?int $operatorId = null): array;

    /**
     * Perform an airtime top-up.
     */
    public function topup(array $payload): TransactionData;

    /**
     * Check the status of a top-up transaction.
     */
    public function checkStatus(string $transactionId): TransactionData;
}
