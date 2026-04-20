<?php

namespace AeenDigital\DigitalServices\Drivers\Reloadly;

use AeenDigital\DigitalServices\Contracts\Domains\AirtimeInterface;
use AeenDigital\DigitalServices\DTOs\BalanceData;
use AeenDigital\DigitalServices\DTOs\TransactionData;
use AeenDigital\DigitalServices\Exceptions\DigitalServiceException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class ReloadlyAirtime implements AirtimeInterface
{
    protected string $clientId;
    protected string $clientSecret;
    protected string $baseUrl = 'https://topups.reloadly.com';
    protected string $authUrl = 'https://auth.reloadly.com/oauth/token';

    public function __construct(array $config)
    {
        $this->clientId = $config['client_id'] ?? '';
        $this->clientSecret = $config['client_secret'] ?? '';
    }

    protected function getAccessToken(): string
    {
        $cacheKey = "reloadly_token_airtime_" . md5($this->clientId);

        return Cache::remember($cacheKey, 3600, function () {
            $response = Http::post($this->authUrl, [
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'grant_type' => 'client_credentials',
                'audience' => $this->baseUrl,
            ]);

            if ($response->failed()) {
                throw DigitalServiceException::providerError("Reloadly Airtime Auth Failed", (string) $response->status());
            }

            return $response->json('access_token');
        });
    }

    public function getBalance(): BalanceData
    {
        $response = Http::withToken($this->getAccessToken())
            ->get($this->baseUrl . '/accounts/balance');

        if ($response->failed()) {
            throw DigitalServiceException::providerError("Reloadly Balance Failed", (string) $response->status());
        }

        return new BalanceData(
            amount: (string) $response->json('balance'),
            currency: $response->json('currencyCode'),
            raw: $response->json()
        );
    }

    public function getCountries(): array
    {
        $response = Http::withToken($this->getAccessToken())
            ->get($this->baseUrl . '/countries');

        return $response->json() ?? [];
    }

    public function getOperators(?string $country = null): array
    {
        $url = $this->baseUrl . '/operators';
        if ($country) {
            $url .= "/countries/{$country}";
        }

        $response = Http::withToken($this->getAccessToken())->get($url);
        return $response->json() ?? [];
    }

    public function autoDetectOperator(string $phone, string $countryCode): array
    {
        $response = Http::withToken($this->getAccessToken())
            ->get($this->baseUrl . "/operators/auto-detect/phone/{$phone}/countries/{$countryCode}");

        return $response->json() ?? [];
    }

    public function getPromotions(?int $operatorId = null): array
    {
        $url = $this->baseUrl . '/promotions';
        if ($operatorId) {
            $url .= "/operators/{$operatorId}";
        }

        $response = Http::withToken($this->getAccessToken())->get($url);
        return $response->json() ?? [];
    }

    public function topup(array $payload): TransactionData
    {
        $response = Http::withToken($this->getAccessToken())
            ->post($this->baseUrl . '/topups', $payload);

        if ($response->failed()) {
            throw DigitalServiceException::providerError("Reloadly Topup Failed", (string) $response->status(), $response->json());
        }

        return new TransactionData(
            transactionId: (string) $response->json('transactionId'),
            status: 'success',
            reference: $payload['customIdentifier'] ?? '',
            rawResponse: $response->json()
        );
    }

    public function checkStatus(string $transactionId): TransactionData
    {
        $response = Http::withToken($this->getAccessToken())
            ->get($this->baseUrl . "/topups/reports/transactions/{$transactionId}");

        if ($response->failed()) {
            throw DigitalServiceException::providerError("Reloadly Status Check Failed", (string) $response->status());
        }

        return new TransactionData(
            transactionId: $transactionId,
            status: 'success', // Should map based on status field in response
            reference: $response->json('customIdentifier'),
            rawResponse: $response->json()
        );
    }
}
