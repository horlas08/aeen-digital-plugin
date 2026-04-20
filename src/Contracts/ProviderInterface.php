<?php

namespace AeenDigital\DigitalServices\Contracts;

use AeenDigital\DigitalServices\DTOs\BalanceData;
use AeenDigital\DigitalServices\DTOs\TransactionData;

interface ProviderInterface
{
    /**
     * Get the current account balance from the provider.
     */
    public function getBalance(): BalanceData;

    /**
     * Get the list of products/categories.
     *
     * @param string|null $type Optional filter (e.g., 'airtime', 'giftcards', 'utility')
     * @return array<\AeenDigital\DigitalServices\DTOs\ProductData>
     */
    public function getProducts(?string $type = null): array;

    /**
     * Perform a purchase/transaction.
     */
    public function purchase(TransactionData $data): TransactionData;

    /**
     * Check the status of a specific transaction.
     */
    public function checkStatus(string $reference): TransactionData;
}
