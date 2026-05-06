<?php

namespace AeenDigital\DigitalServices\Drivers\Reloadly;

use AeenDigital\DigitalServices\Contracts\Domains\UtilityInterface;
use AeenDigital\DigitalServices\DTOs\BalanceData;
use AeenDigital\DigitalServices\DTOs\TransactionData;
use AeenDigital\DigitalServices\Exceptions\DigitalServiceException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class ReloadlyUtility implements UtilityInterface
{
    protected string $clientId;
    protected string $clientSecret;
    protected string $baseUrl = 'https://utilities.reloadly.com';
    protected string $authUrl = 'https://auth.reloadly.com/oauth/token';

    public function __construct(array $config)
    {
        $this->clientId = $config['client_id'] ?? '';
        $this->clientSecret = $config['client_secret'] ?? '';
    }

    protected function getAccessToken(): string
    {
        $cacheKey = "reloadly_token_utility_" . md5($this->clientId);

        return Cache::remember($cacheKey, 3600, function () {
            $response = Http::post($this->authUrl, [
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'grant_type' => 'client_credentials',
                'audience' => $this->baseUrl,
            ]);

            if ($response->failed()) {
                throw DigitalServiceException::providerError("Reloadly Utility Auth Failed", (string) $response->status());
            }

            return $response->json('access_token');
        });
    }

    public function getBalance(): BalanceData
    {
        $response = Http::withToken($this->getAccessToken())
            ->get($this->baseUrl . '/accounts/balance');

        if ($response->failed()) {
            throw DigitalServiceException::providerError("Reloadly Utility Balance Failed", (string) $response->status());
        }

        return new BalanceData(
            amount: (string) $response->json('balance'),
            currency: $response->json('currencyCode'),
            raw: $response->json()
        );
    }

    public function getBillers(?string $type = null, ?string $country = null): array
    {
        $url = $this->baseUrl . '/billers';
        $params = [];
        if ($type) $params['type'] = $type;
        if ($country) $params['countryCode'] = $country;

        $response = Http::withToken($this->getAccessToken())->get($url, $params);
        return $response->json() ?? [];
    }

    public function verifySubscriber(string $billerId, string $accountNumber): array
    {
        $response = Http::withToken($this->getAccessToken())
            ->get($this->baseUrl . "/billers/{$billerId}/subscribers/{$accountNumber}");

        return $response->json() ?? [];
    }

    public function pay(array $payload): TransactionData
    {
        $response = Http::withToken($this->getAccessToken())->post($this->baseUrl . '/pay', $payload);

        if ($response->failed()) {
            throw DigitalServiceException::providerError("Reloadly Utility Payment Failed", (string) $response->status(), $response->json());
        }

        return new TransactionData(
            transactionId: (string) $response->json('transactionId'),
            status: 'success',
            reference: $payload['referenceId'] ?? '',
            rawResponse: $response->json()
        );
    }
}
