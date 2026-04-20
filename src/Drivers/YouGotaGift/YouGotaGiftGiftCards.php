<?php

namespace AeenDigital\DigitalServices\Drivers\YouGotaGift;

use AeenDigital\DigitalServices\Contracts\Domains\GiftCardInterface;
use AeenDigital\DigitalServices\DTOs\BalanceData;
use AeenDigital\DigitalServices\DTOs\TransactionData;
use AeenDigital\DigitalServices\Exceptions\DigitalServiceException;
use Illuminate\Support\Facades\Http;

class YouGotaGiftGiftCards implements GiftCardInterface
{
    protected string $apiKey;
    protected string $apiSecret;
    protected string $baseUrl;

    public function __construct(array $config)
    {
        $this->apiKey = $config['api_key'] ?? '';
        $this->apiSecret = $config['api_secret'] ?? '';
        $sandbox = $config['sandbox'] ?? true;
        
        $this->baseUrl = $sandbox 
            ? 'https://sandbox.yougotagift.com/v2' 
            : 'https://api.yougotagift.com/v2';
    }

    protected function getHeaders(array $payload = []): array
    {
        $timestamp = time();
        $signature = $this->generateSignature($payload, $timestamp);

        return [
            'API-Key' => $this->apiKey,
            'Timestamp' => $timestamp,
            'X-Signature' => $signature,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    protected function generateSignature(array $payload, int $timestamp): string
    {
        $data = json_encode($payload) . $timestamp;
        return hash_hmac('sha256', $data, $this->apiSecret);
    }

    public function getBalance(): BalanceData
    {
        $response = Http::withHeaders($this->getHeaders())
            ->get($this->baseUrl . '/account/');

        if ($response->failed()) {
            throw DigitalServiceException::providerError("YOUGotaGift Balance Failed", (string) $response->status(), $response->json());
        }

        return new BalanceData(
            amount: (string) $response->json('balance'),
            currency: $response->json('currency'),
            credit: (string) $response->json('credit_limit', '0'),
            raw: $response->json()
        );
    }

    public function getCategories(): array
    {
        $response = Http::withHeaders($this->getHeaders())
            ->get($this->baseUrl . '/categories/');

        return $response->json() ?? [];
    }

    public function getProducts(array $filters = []): array
    {
        $response = Http::withHeaders($this->getHeaders())
            ->get($this->baseUrl . '/brands/', $filters);

        return $response->json() ?? [];
    }

    public function getDensities(string $brandCode): array
    {
        return $this->getProducts(['brand_code' => $brandCode]);
    }

    public function order(array $payload): TransactionData
    {
        $response = Http::withHeaders($this->getHeaders($payload))
            ->post($this->baseUrl . '/orders/', $payload);

        if ($response->failed()) {
            throw DigitalServiceException::providerError("YOUGotaGift Order Failed", (string) $response->status(), $response->json());
        }

        $orderId = $response->json('order_id');
        
        return new TransactionData(
            transactionId: (string) $orderId,
            status: 'success',
            reference: $payload['transaction_id'] ?? $orderId,
            rawResponse: $response->json()
        );
    }

    public function queryOrder(string $orderId): TransactionData
    {
        $response = Http::withHeaders($this->getHeaders())
            ->get($this->baseUrl . "/orders/{$orderId}/");

        if ($response->failed()) {
            throw DigitalServiceException::providerError("YOUGotaGift Query Failed", (string) $response->status());
        }

        $data = $response->json();
        return new TransactionData(
            transactionId: (string) $orderId,
            status: $this->mapStatus($data['status'] ?? 'pending'),
            reference: $data['external_id'] ?? $orderId,
            rawResponse: $data
        );
    }

    public function getHistory(array $filters = []): array
    {
        $response = Http::withHeaders($this->getHeaders())
            ->get($this->baseUrl . '/orders/', $filters);

        return $response->json() ?? [];
    }

    protected function mapStatus(string $status): string
    {
        return match (strtolower($status)) {
            'success', 'delivered' => 'success',
            'failed', 'cancelled' => 'failed',
            default => 'pending',
        };
    }
}
