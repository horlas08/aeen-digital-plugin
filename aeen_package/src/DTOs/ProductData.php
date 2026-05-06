<?php

namespace AeenDigital\DigitalServices\DTOs;

readonly class ProductData
{
    public function __construct(
        public string $id,
        public string $name,
        public float $price,
        public string $currency,
        public string $category,
        public bool $available = true,
        public array $metadata = [],
        public array $raw = []
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => $this->price,
            'currency' => $this->currency,
            'category' => $this->category,
            'available' => $this->available,
            'metadata' => $this->metadata,
        ];
    }
}
