<?php

namespace AeenDigital\DigitalServices\Drivers;

use AeenDigital\DigitalServices\Contracts\ProviderInterface;
use AeenDigital\DigitalServices\DTOs\BalanceData;
use AeenDigital\DigitalServices\DTOs\ProductData;
use AeenDigital\DigitalServices\DTOs\TransactionData;
use AeenDigital\DigitalServices\Exceptions\DigitalServiceException;
use Illuminate\Support\Facades\Http;

class YouGotaGiftDriver implements ProviderInterface
{
    protected string $apiKey;
    protected string $apiSecret;
    protected bool $sandbox;
    protected string $baseUrl = 'https://business.yougotagift.com/api/v2/';

    public function __construct(array $config)
    {
        $this->apiKey = $config['api_key'] ?? '';
        $this->apiSecret = $config['api_secret'] ?? '';
        $this->sandbox = $config['sandbox'] ?? true;
    }

    /**
     * Generate HMAC-SHA256 Headers.
     */
    protected function getHeaders(): array
    {
        $date = gmdate('D, d M Y H:i:s \G\M\T');
        $signatureString = "date: {$date}";
        $signature = base64_encode(hash_hmac('sha256', $signatureString, $this->apiSecret, true));

        return [
            'Date' => $date,
            'Authorization' => sprintf(
                'hmac-sha256 keyId="%s", algorithm="hmac-sha256", headers="date", signature="%s"',
                $this->apiKey,
                $signature
            ),
            'Content-Type' => 'application/json',
        ];
    }

    public function getBalance(): BalanceData
    {
        $response = Http::withHeaders($this->getHeaders())
            ->get($this->baseUrl . 'account/');

        if ($response->failed()) {
            throw DigitalServiceException::providerError("YouGotaGift Balance Check Failed", (string) $response->status(), $response->json() ?? []);
        }

        return new BalanceData(
            amount: (string) $response->json('working_balance'),
            currency: $response->json('currency', 'AED'),
            raw: $response->json()
        );
    }

    public function getProducts(?string $type = null): array
    {
        $response = Http::withHeaders($this->getHeaders())
            ->get($this->baseUrl . 'brands/');

        $products = [];
        if ($response->successful()) {
            foreach ($response->json('results') as $brand) {
                // YouGotaGift brands often have multiple denominations
                $products[] = new ProductData(
                    id: (string) $brand['code'],
                    name: $brand['name'],
                    price: 0, // Varies
                    currency: $brand['currency'] ?? 'AED',
                    category: 'giftcard',
                    available: (bool) $brand['is_active'],
                    metadata: [
                        'denominations' => $brand['denominations'] ?? [],
                        'brand_image' => $brand['image_url'] ?? null,
                    ],
                    raw: $brand
                );
            }
        }

        return $products;
    }

    public function purchase(TransactionData $data): TransactionData
    {
        $payload = [
            'external_id' => $data->reference,
            'brand_code' => $data->rawResponse['brandCode'] ?? '',
            'amount' => $data->rawResponse['amount'] ?? 0,
            'quantity' => 1,
            'recipient_name' => $data->rawResponse['recipientName'] ?? 'Customer',
            'recipient_email' => $data->rawResponse['recipientEmail'] ?? '',
        ];

        $response = Http::withHeaders($this->getHeaders())
            ->post($this->baseUrl . 'orders/', $payload);

        if ($response->failed()) {
            throw DigitalServiceException::providerError("YouGotaGift Purchase Failed", (string) $response->status(), $response->json() ?? []);
        }

        $order = $response->json();
        return new TransactionData(
            transactionId: (string) $order['order_id'],
            status: 'success',
            reference: $data->reference,
            message: "Gift card order placed",
            rawResponse: $order
        );
    }

    public function checkStatus(string $reference): TransactionData
    {
        $response = Http::withHeaders($this->getHeaders())
            ->get($this->baseUrl . "orders/{$reference}/");

        if ($response->failed()) {
            throw DigitalServiceException::providerError("YouGotaGift Status Check Failed", (string) $response->status(), $response->json() ?? []);
        }

        $order = $response->json();
        return new TransactionData(
            transactionId: (string) $order['order_id'],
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
            default => 'pending',
        };
    }
}
