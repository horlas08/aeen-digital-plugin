<?php

namespace AeenDigital\DigitalServices\Drivers\Wupex;

use AeenDigital\DigitalServices\Contracts\Domains\GiftCardInterface;
use AeenDigital\DigitalServices\DTOs\BalanceData;
use AeenDigital\DigitalServices\DTOs\TransactionData;
use AeenDigital\DigitalServices\Exceptions\DigitalServiceException;
use Illuminate\Support\Facades\Http;

class WupexGiftCards implements GiftCardInterface
{
    protected string $apiKey;
    protected string $baseUrl;
    protected string $merchantCode;

    public function __construct(array $config)
    {
        $this->apiKey = $config['api_key'] ?? '';
        $this->merchantCode = $config['merchant_code'] ?? '';
        $sandbox = $config['sandbox'] ?? true;
        
        $this->baseUrl = $sandbox 
            ? 'https://sandbox-service.wupex.com/api' 
            : 'https://service.wupex.com/api';
    }

    protected function getHeaders(): array
    {
        return [
            'x-api-key' => $this->apiKey,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'Accept-Language' => 'en-US',
        ];
    }

    public function getBalance(): BalanceData
    {
        $response = Http::withHeaders($this->getHeaders())
            ->get($this->baseUrl . '/customer/balance');

        if ($response->failed()) {
            throw DigitalServiceException::providerError("Wupex Balance Failed", (string) $response->status(), $response->json());
        }

        return new BalanceData(
            amount: (string) ($response->json('data.total_balance') ?? $response->json('data.combined_balance')),
            currency: $response->json('data.currency', 'USD'),
            credit: (string) $response->json('data.credit_limit', '0'),
            raw: $response->json()
        );
    }

    public function getCategories(): array
    {
        // Wupex returns categories as part of the product list or has no separate endpoint
        return [];
    }

    public function getProducts(array $filters = []): array
    {
        $response = Http::withHeaders($this->getHeaders())
            ->post($this->baseUrl . '/product/merchant/invited/list', $filters);

        if ($response->failed()) {
            return [];
        }

        return $response->json('data.data') ?? [];
    }

    public function getDensities(string $brandCode): array
    {
        return $this->getProducts(['search' => $brandCode]);
    }

    public function order(array $payload): TransactionData
    {
        $response = Http::withHeaders($this->getHeaders())
            ->post($this->baseUrl . '/order/pull-codes', $payload);

        if ($response->failed() || $response->json('status') != 'success') {
            throw DigitalServiceException::providerError(
                "Wupex Order Failed: " . ($response->json('message') ?? 'Unknown error'),
                (string) $response->status(),
                $response->json()
            );
        }

        $orderId = $response->json('data.order_id');
        
        return new TransactionData(
            transactionId: (string) $orderId,
            status: 'success',
            reference: $payload['custom_id'] ?? $orderId,
            rawResponse: $response->json()
        );
    }

    public function queryOrder(string $orderId): TransactionData
    {
        $response = Http::withHeaders($this->getHeaders())
            ->post($this->baseUrl . '/order/detail', ['order_id' => $orderId]);

        if ($response->failed()) {
            throw DigitalServiceException::providerError("Wupex Query Failed", (string) $response->status());
        }

        $data = $response->json('data');
        return new TransactionData(
            transactionId: (string) ($data['order_id'] ?? $orderId),
            status: $this->mapStatus($data['status'] ?? 'pending'),
            reference: $data['custom_id'] ?? $orderId,
            rawResponse: $data
        );
    }

    public function getHistory(array $filters = []): array
    {
        $response = Http::withHeaders($this->getHeaders())
            ->post($this->baseUrl . '/order/list', $filters);

        return $response->json('data.data') ?? [];
    }

    protected function mapStatus(string $status): string
    {
        return match (strtolower($status)) {
            'completed', 'success' => 'success',
            'failed', 'cancelled' => 'failed',
            default => 'pending',
        };
    }
}
