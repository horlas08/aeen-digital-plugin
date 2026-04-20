<?php

namespace AeenDigital\DigitalServices\Drivers;

use AeenDigital\DigitalServices\Contracts\ProviderInterface;
use AeenDigital\DigitalServices\DTOs\BalanceData;
use AeenDigital\DigitalServices\DTOs\ProductData;
use AeenDigital\DigitalServices\DTOs\TransactionData;
use AeenDigital\DigitalServices\Exceptions\DigitalServiceException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class ReloadlyDriver implements ProviderInterface
{
    protected string $clientId;
    protected string $clientSecret;
    protected bool $sandbox;
    protected string $authUrl = 'https://auth.reloadly.com/oauth/token';

    public function __construct(array $config)
    {
        $this->clientId = $config['client_id'] ?? '';
        $this->clientSecret = $config['client_secret'] ?? '';
        $this->sandbox = $config['sandbox'] ?? true;
    }

    /**
     * Get the appropriate base URL for the service.
     */
    protected function getBaseUrl(string $service = 'topups'): string
    {
        return "https://{$service}.reloadly.com";
    }

    /**
     * Get OAuth2 Access Token.
     */
    protected function getAccessToken(string $service = 'topups'): string
    {
        $cacheKey = "reloadly_token_{$service}_" . md5($this->clientId);

        return Cache::remember($cacheKey, 3600, function () use ($service) {
            $audience = $this->getBaseUrl($service);
            
            $response = Http::post($this->authUrl, [
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'grant_type' => 'client_credentials',
                'audience' => $audience,
            ]);

            if ($response->failed()) {
                throw DigitalServiceException::providerError(
                    "Reloadly Authentication Failed: " . $response->body(),
                    (string) $response->status(),
                    $response->json() ?? []
                );
            }

            return $response->json('access_token');
        });
    }

    public function getBalance(): BalanceData
    {
        // Reloadly has different balances for topups vs giftcards. We default to topups here.
        $token = $this->getAccessToken('topups');
        
        $response = Http::withToken($token)
            ->get($this->getBaseUrl('topups') . '/accounts/balance');

        if ($response->failed()) {
            throw DigitalServiceException::providerError("Failed to fetch Reloadly balance", (string) $response->status(), $response->json() ?? []);
        }

        return new BalanceData(
            amount: (string) $response->json('balance'),
            currency: $response->json('currencyCode'),
            raw: $response->json()
        );
    }

    public function getProducts(?string $type = null): array
    {
        $type = $type ?: 'airtime';
        $products = [];

        if ($type === 'airtime') {
            $token = $this->getAccessToken('topups');
            $response = Http::withToken($token)->get($this->getBaseUrl('topups') . '/operators');
            
            if ($response->successful()) {
                foreach ($response->json() as $op) {
                    $products[] = new ProductData(
                        id: (string) $op['operatorId'],
                        name: $op['name'],
                        price: 0, // Airtime operators have range/fixed amounts, price varies
                        currency: $op['senderCurrencyCode'],
                        category: 'airtime',
                        available: true,
                        metadata: ['country' => $op['country']['name']],
                        raw: $op
                    );
                }
            }
        } elseif ($type === 'giftcards') {
            $token = $this->getAccessToken('giftcards');
            $response = Http::withToken($token)->get($this->getBaseUrl('giftcards') . '/products');
            
            if ($response->successful()) {
                foreach ($response->json() as $prod) {
                    $products[] = new ProductData(
                        id: (string) $prod['productId'],
                        name: $prod['productName'],
                        price: (float) $prod['fixedRecipientDenominations'][0] ?? 0,
                        currency: $prod['recipientCurrencyCode'],
                        category: 'giftcard',
                        available: true,
                        metadata: ['brand' => $prod['brand']['name']],
                        raw: $prod
                    );
                }
            }
        }

        return $products;
    }

    public function purchase(TransactionData $data): TransactionData
    {
        // In a real implementation, we would branch logic based on product category
        // For simplicity, we implement the Airtime flow here
        $token = $this->getAccessToken('topups');
        
        $response = Http::withToken($token)
            ->post($this->getBaseUrl('topups') . '/topups', [
                'operatorId' => $data->rawResponse['operatorId'] ?? '',
                'amount' => $data->rawResponse['amount'] ?? 0,
                'useLocalAmount' => true,
                'recipientPhone' => [
                    'countryCode' => $data->rawResponse['countryCode'] ?? '',
                    'number' => $data->rawResponse['phone'] ?? '',
                ],
                'customIdentifier' => $data->reference,
            ]);

        if ($response->failed()) {
            throw DigitalServiceException::providerError("Reloadly Purchase Failed", (string) $response->status(), $response->json() ?? []);
        }

        return new TransactionData(
            transactionId: (string) $response->json('transactionId'),
            status: 'success',
            reference: $data->reference,
            message: "Top-up successful",
            rawResponse: $response->json()
        );
    }

    public function checkStatus(string $reference): TransactionData
    {
        $token = $this->getAccessToken('topups');
        
        $response = Http::withToken($token)
            ->get($this->getBaseUrl('topups') . "/topups/reports/transactions/custom-identifier/{$reference}");

        if ($response->failed()) {
            throw DigitalServiceException::providerError("Reloadly Status Check Failed", (string) $response->status(), $response->json() ?? []);
        }

        $data = $response->json();
        return new TransactionData(
            transactionId: (string) ($data['transactionId'] ?? ''),
            status: $this->mapStatus($data['status'] ?? 'PENDING'),
            reference: $reference,
            rawResponse: $data
        );
    }

    protected function mapStatus(string $status): string
    {
        return match (strtoupper($status)) {
            'SUCCESSFUL', 'SUCCESS' => 'success',
            'PENDING' => 'pending',
            'FAILED' => 'failed',
            'REFUNDED' => 'refunded',
            default => 'pending',
        };
    }
}
