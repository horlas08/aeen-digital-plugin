<?php

namespace AeenDigital\DigitalServices\Drivers\Reloadly;

use AeenDigital\DigitalServices\Contracts\Domains\GiftCardInterface;
use AeenDigital\DigitalServices\DTOs\BalanceData;
use AeenDigital\DigitalServices\DTOs\TransactionData;
use AeenDigital\DigitalServices\Exceptions\DigitalServiceException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class ReloadlyGiftCards implements GiftCardInterface
{
    protected string $clientId;
    protected string $clientSecret;
    protected string $baseUrl = 'https://giftcards.reloadly.com';
    protected string $authUrl = 'https://auth.reloadly.com/oauth/token';

    public function __construct(array $config)
    {
        $this->clientId = $config['client_id'] ?? '';
        $this->clientSecret = $config['client_secret'] ?? '';
    }

    protected function getAccessToken(): string
    {
        $cacheKey = "reloadly_token_giftcards_" . md5($this->clientId);

        return Cache::remember($cacheKey, 3600, function () {
            $response = Http::post($this->authUrl, [
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'grant_type' => 'client_credentials',
                'audience' => $this->baseUrl,
            ]);

            if ($response->failed()) {
                throw DigitalServiceException::providerError("Reloadly GiftCards Auth Failed", (string) $response->status());
            }

            return $response->json('access_token');
        });
    }

    public function getBalance(): BalanceData
    {
        $response = Http::withToken($this->getAccessToken())
            ->get($this->baseUrl . '/accounts/balance');

        if ($response->failed()) {
            throw DigitalServiceException::providerError("Reloadly GiftCards Balance Failed", (string) $response->status());
        }

        return new BalanceData(
            amount: (string) $response->json('balance'),
            currency: $response->json('currencyCode'),
            raw: $response->json()
        );
    }

    public function getCategories(): array
    {
        // Reloadly uses categories endpoint for gift cards
        $response = Http::withToken($this->getAccessToken())->get($this->baseUrl . '/categories');
        return $response->json() ?? [];
    }

    public function getProducts(array $filters = []): array
    {
        $response = Http::withToken($this->getAccessToken())->get($this->baseUrl . '/products', $filters);
        return $response->json() ?? [];
    }

    public function getDensities(string $brandCode): array
    {
        // brandCode can be used as a filter in products list
        return $this->getProducts(['brand_name' => $brandCode]);
    }

    public function order(array $payload): TransactionData
    {
        $response = Http::withToken($this->getAccessToken())->post($this->baseUrl . '/orders', $payload);

        if ($response->failed()) {
            throw DigitalServiceException::providerError("Reloadly GiftCards Order Failed", (string) $response->status(), $response->json());
        }

        return new TransactionData(
            transactionId: (string) $response->json('transactionId'),
            status: 'success',
            reference: $payload['customIdentifier'] ?? '',
            rawResponse: $response->json()
        );
    }

    public function queryOrder(string $orderId): TransactionData
    {
        $response = Http::withToken($this->getAccessToken())->get($this->baseUrl . "/orders/{$orderId}");

        if ($response->failed()) {
            throw DigitalServiceException::providerError("Reloadly Order Check Failed", (string) $response->status());
        }

        return new TransactionData(
            transactionId: (string) $orderId,
            status: 'success',
            reference: $response->json('customIdentifier'),
            rawResponse: $response->json()
        );
    }

    public function getHistory(array $filters = []): array
    {
        $response = Http::withToken($this->getAccessToken())->get($this->baseUrl . '/reports/transactions', $filters);
        return $response->json('content') ?? [];
    }
}
