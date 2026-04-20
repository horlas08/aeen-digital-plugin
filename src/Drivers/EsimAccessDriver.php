<?php

namespace AeenDigital\DigitalServices\Drivers;

use AeenDigital\DigitalServices\Contracts\ProviderInterface;
use AeenDigital\DigitalServices\DTOs\BalanceData;
use AeenDigital\DigitalServices\DTOs\ProductData;
use AeenDigital\DigitalServices\DTOs\TransactionData;
use AeenDigital\DigitalServices\Exceptions\DigitalServiceException;
use Illuminate\Support\Facades\Http;

class EsimAccessDriver implements ProviderInterface
{
    protected string $accessCode;
    protected string $secretKey;
    protected bool $sandbox;
    protected string $baseUrl = 'https://api.esimaccess.com/api/v1/';

    public function __construct(array $config)
    {
        $this->accessCode = $config['access_code'] ?? '';
        $this->secretKey = $config['secret_key'] ?? '';
        $this->sandbox = $config['sandbox'] ?? true;
    }

    /**
     * Generate custom headers for EsimAccess.
     */
    protected function getHeaders(array $payload = []): array
    {
        // Many eSIM APIs use a signature. Based on research, 
        // EsimAccess uses AccessCode and SecretKey differently per version.
        // For v1, we'll assume standard Header auth for now.
        return [
            'AccessCode' => $this->accessCode,
            'Content-Type' => 'application/json',
        ];
    }

    public function getBalance(): BalanceData
    {
        $response = Http::withHeaders($this->getHeaders())
            ->get($this->baseUrl . 'account/balance');

        if ($response->failed() || $response->json('code') != 0) {
            throw DigitalServiceException::providerError(
                "EsimAccess Balance Failed: " . ($response->json('message') ?? 'Unknown'),
                (string) $response->json('code'),
                $response->json() ?? []
            );
        }

        return new BalanceData(
            amount: (string) $response->json('data.balance'),
            currency: $response->json('data.currency', 'USD'),
            raw: $response->json()
        );
    }

    public function getProducts(?string $type = null): array
    {
        // EsimAccess primarily lists packages.
        $response = Http::withHeaders($this->getHeaders())
            ->get($this->baseUrl . 'packages');

        $products = [];
        if ($response->successful() && $response->json('code') == 0) {
            foreach ($response->json('data.list') as $pkg) {
                $products[] = new ProductData(
                    id: (string) $pkg['packageCode'],
                    name: $pkg['packageName'],
                    price: (float) $pkg['price'],
                    currency: $pkg['currency'] ?? 'USD',
                    category: 'esim',
                    available: true,
                    metadata: [
                        'location' => $pkg['locationName'],
                        'duration' => $pkg['duration'],
                        'volume' => $pkg['volume'],
                    ],
                    raw: $pkg
                );
            }
        }

        return $products;
    }

    public function purchase(TransactionData $data): TransactionData
    {
        $payload = [
            'packageCode' => $data->rawResponse['packageCode'] ?? '',
            'count' => 1,
            'transactionId' => $data->reference, // Idempotency
        ];

        $response = Http::withHeaders($this->getHeaders($payload))
            ->post($this->baseUrl . 'orders', $payload);

        if ($response->failed() || $response->json('code') != 0) {
            throw DigitalServiceException::providerError(
                "EsimAccess Purchase Failed",
                (string) $response->json('code'),
                $response->json() ?? []
            );
        }

        $order = $response->json('data');
        return new TransactionData(
            transactionId: (string) $order['orderNo'],
            status: 'success',
            reference: $data->reference,
            qrCodeUrl: $order['esimList'][0]['qrCode'] ?? null,
            message: "eSIM ordered successfully",
            rawResponse: $order
        );
    }

    public function checkStatus(string $reference): TransactionData
    {
        $response = Http::withHeaders($this->getHeaders())
            ->get($this->baseUrl . "orders/{$reference}");

        if ($response->failed() || $response->json('code') != 0) {
            throw DigitalServiceException::providerError("EsimAccess Status Check Failed", (string) $response->json('code'), $response->json() ?? []);
        }

        $order = $response->json('data');
        return new TransactionData(
            transactionId: (string) $order['orderNo'],
            status: $this->mapStatus($order['status']),
            reference: $reference,
            qrCodeUrl: $order['esimList'][0]['qrCode'] ?? null,
            rawResponse: $order
        );
    }

    protected function mapStatus(int $status): string
    {
        return match ($status) {
            1 => 'pending',
            2 => 'success',
            3 => 'failed',
            default => 'pending',
        };
    }
}
