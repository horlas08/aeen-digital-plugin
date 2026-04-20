<?php

namespace AeenDigital\DigitalServices\Contracts\Domains;

use AeenDigital\DigitalServices\DTOs\BalanceData;
use AeenDigital\DigitalServices\DTOs\TransactionData;

interface EsimInterface
{
    /**
     * Get the balance for the eSIM domain.
     */
    public function getBalance(): BalanceData;

    /**
     * Get the list of eSIM packages.
     */
    public function getPackages(array $filters = []): array;

    /**
     * Order a new eSIM profile.
     */
    public function order(array $payload): TransactionData;

    /**
     * Query eSIM profile details or status.
     */
    public function query(string $iccid): TransactionData;

    /**
     * Top-up an existing eSIM profile.
     */
    public function topup(array $payload): TransactionData;

    /**
     * Get data usage for an eSIM.
     */
    public function getUsage(string $iccid): array;

    /**
     * Suspend/Unsuspend/Revoke Lifecycle management.
     */
    public function suspend(string $iccid): bool;
    public function unsuspend(string $iccid): bool;
    public function revoke(string $iccid): bool;

    /**
     * Send SMS to the eSIM if supported.
     */
    public function sendSms(string $iccid, string $message): bool;
}
