<?php

namespace AeenDigital\DigitalServices\DTOs;

readonly class TransactionData
{
    public function __construct(
        public string $transactionId,
        public string $status, // success, pending, failed, refunded
        public string $reference, // client-side reference
        public ?string $cardNumber = null,
        public ?string $pinCode = null,
        public ?string $qrCodeUrl = null,
        public ?string $message = null,
        public array $rawResponse = []
    ) {}

    public function toArray(): array
    {
        return [
            'transaction_id' => $this->transactionId,
            'status' => $this->status,
            'reference' => $this->reference,
            'card_number' => $this->cardNumber,
            'pin_code' => $this->pinCode,
            'qr_code_url' => $this->qrCodeUrl,
            'message' => $this->message,
        ];
    }
}
