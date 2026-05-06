<?php

namespace AeenDigital\DigitalServices\Contracts\Domains;

use AeenDigital\DigitalServices\DTOs\BalanceData;
use AeenDigital\DigitalServices\DTOs\TransactionData;

interface GiftCardInterface
{
    /**
     * Get the balance for the gift card domain.
     */
    public function getBalance(): BalanceData;

    /**
     * Get categories (if supported by provider).
     */
    public function getCategories(): array;

    /**
     * Get brands/products.
     */
    public function getProducts(array $filters = []): array;

    /**
     * Get discounts or fixed denominations for products.
     */
    public function getDensities(string $brandCode): array;

    /**
     * Place an order for a gift card.
     */
    public function order(array $payload): TransactionData;

    /**
     * Check order status or history.
     */
    public function queryOrder(string $orderId): TransactionData;

    /**
     * Get order history.
     */
    public function getHistory(array $filters = []): array;
}
