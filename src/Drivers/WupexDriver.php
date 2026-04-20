<?php

namespace AeenDigital\DigitalServices\Drivers;

use AeenDigital\DigitalServices\Contracts\ProviderInterface;
use AeenDigital\DigitalServices\DTOs\BalanceData;
use AeenDigital\DigitalServices\DTOs\ProductData;
use AeenDigital\DigitalServices\DTOs\TransactionData;
use AeenDigital\DigitalServices\Exceptions\DigitalServiceException;
use Illuminate\Support\Facades\Http;

class WupexDriver implements ProviderInterface
{
    protected string $apiKey;
    protected string $merchantCode;
    protected bool $sandbox;
    protected string $baseUrl;

    public function __construct(array $config)
    {
        $this->apiKey = $config['api_key'] ?? '';
        $this->merchantCode = $config['merchant_code'] ?? '';
        $this->sandbox = $config['sandbox'] ?? true;
        
        $this->baseUrl = $this->sandbox 
            ? 'https://sandbox-service.wupex.com/api' 
            : 'https://service.wupex.com/api';
    }

    protected function getHeaders(): array
    {
        return [
            'x-api-key' => $this->apiKey,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    public function getBalance(): BalanceData
    {
        $response = Http::withHeaders($this->getHeaders())
            ->get($this->baseUrl . '/customer/balance');

        if ($response->failed() || $response->json('status') != 'success') {
            throw DigitalServiceException::providerError(
                "Wupex Balance Failed: " . ($response->json('message') ?? 'Unknown'),
                (string) ($response->json('code') ?? $response->status()),
                $response->json() ?? []
            );
        }

        return new BalanceData(
            amount: (string) $response->json('data.balance'),
            currency: $response->json('data.currency', 'USD'),
            credit: (string) $response->json('data.credit'),
            raw: $response->json()
        );
    }

    public function getProducts(?string $type = null): array
    {
        $response = Http::withHeaders($this->getHeaders())
            ->get($this->baseUrl . '/products');

        $products = [];
        if ($response->successful() && $response->json('status') == 'success') {
            foreach ($response->json('data') as $prod) {
                $products[] = new ProductData(
                    id: (string) $prod['sku'],
                    name: $prod['name'],
                    price: (float) $prod['price'],
                    currency: $prod['currency'] ?? 'USD',
                    category: 'giftcard',
                    available: (bool) ($prod['stock_status'] === 'in_stock'),
                    metadata: [
                        'face_value' => $prod['face_value'],
                        'brand' => $prod['brand'],
                        'country' => $prod['country'],
                    ],
                    raw: $prod
                );
            }
        }

        return $products;
    }

    public function purchase(TransactionData $data): TransactionData
    {
        // Wupex orders are sent as an array
        $payload = [
            [
                'merchant' => $this->merchantCode,
                'sku' => $data->rawResponse['sku'] ?? '',
                'quantity' => 1,
                'custom_id' => $data->reference,
            ]
        ];

        $response = Http::withHeaders($this->getHeaders())
            ->post($this->baseUrl . '/order/pull-codes', $payload);

        if ($response->failed() || $response->json('status') != 'success') {
            throw DigitalServiceException::providerError(
                "Wupex Purchase Failed",
                (string) ($response->json('code') ?? $response->status()),
                $response->json() ?? []
            );
        }

        $order = $response->json('data')[0] ?? [];
        return new TransactionData(
            transactionId: (string) ($order['order_id'] ?? ''),
            status: 'success',
            reference: $data->reference,
            cardNumber: $order['codes'][0]['code'] ?? null,
            pinCode: $order['codes'][0]['pin'] ?? null,
            message: "Wupex order completed",
            rawResponse: $response->json()
        );
    }

    public function checkStatus(string $reference): TransactionData
    {
        // Wupex uses order ID for status checks
        $response = Http::withHeaders($this->getHeaders())
            ->get($this->baseUrl . "/order/{$reference}");

        if ($response->failed() || $response->json('status') != 'success') {
            throw DigitalServiceException::providerError("Wupex Status Check Failed", (string) $response->status(), $response->json() ?? []);
        }

        $order = $response->json('data');
        return new TransactionData(
            transactionId: (string) ($order['order_id'] ?? ''),
            status: $this->mapStatus($order['status']),
            reference: $reference,
            rawResponse: $order
        );
    }

    protected function mapStatus(string $status): string
    {
        return match (strtolower($status)) {
            'completed' => 'success',
            'pending' => 'pending',
            'failed' => 'failed',
            'cancelled' => 'failed',
            default => 'pending',
        };
    }
}
