<?php

namespace AeenDigital\DigitalServices\DTOs;

readonly class BalanceData
{
    public function __construct(
        public string $amount,
        public string $currency,
        public ?string $credit = null,
        public array $raw = []
    ) {}

    /**
     * Helper to get a formatted string or array representation if needed.
     */
    public function toArray(): array
    {
        return [
            'amount' => $this->amount,
            'currency' => $this->currency,
            'credit' => $this->credit,
        ];
    }
}
