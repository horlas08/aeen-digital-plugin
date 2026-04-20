<?php

namespace AeenDigital\DigitalServices\Drivers;

use AeenDigital\DigitalServices\Contracts\ProviderInterface;
use AeenDigital\DigitalServices\DTOs\BalanceData;
use AeenDigital\DigitalServices\DTOs\ProductData;
use AeenDigital\DigitalServices\DTOs\TransactionData;
use AeenDigital\DigitalServices\Exceptions\DigitalServiceException;
use Illuminate\Support\Facades\Http;

class LikeCardDriver implements ProviderInterface
{
    protected string $email;
    protected string $password;
    protected string $deviceId;
    protected string $securityCode;
    protected string $apiSecret;
    protected bool $sandbox;
    protected string $baseUrl = 'https://taxes.like4app.com/online/';

    public function __construct(array $config)
    {
        $this->email = $config['email'] ?? '';
        $this->password = $config['password'] ?? '';
        $this->deviceId = $config['device_id'] ?? '';
        $this->securityCode = $config['security_code'] ?? '';
        $this->apiSecret = $config['api_secret'] ?? '';
        $this->sandbox = $config['sandbox'] ?? true;
    }

    /**
     * Get common authentication parameters for LikeCard requests.
     */
    protected function getAuthParams(): array
    {
        return [
            'deviceId' => $this->deviceId,
            'email' => $this->email,
            'password' => $this->password,
            'securityCode' => $this->securityCode,
            'langId' => 2, // Default to English
        ];
    }

    public function getBalance(): BalanceData
    {
        $response = Http::asForm()->post($this->baseUrl . 'check_balance', $this->getAuthParams());

        if ($response->failed() || $response->json('response') == 0) {
            throw DigitalServiceException::providerError(
                "LikeCard Balance Check Failed: " . ($response->json('message') ?? 'Unknown Error'),
                (string) $response->status(),
                $response->json() ?? []
            );
        }

        return new BalanceData(
            amount: (string) $response->json('balance'),
            currency: 'SAR', // LikeCard usually defaults to SAR or merchant currency
            raw: $response->json()
        );
    }

    public function getProducts(?string $type = null): array
    {
        // LikeCard categorizes products. First get categories.
        $response = Http::asForm()->post($this->baseUrl . 'categories', $this->getAuthParams());
        
        $products = [];
        if ($response->successful() && $response->json('response') != 0) {
            foreach ($response->json('categories') as $cat) {
                // If type filter is provided, we might want to skip non-matching categories
                // but LikeCard doesn't have a clean 'type' mapping without searching names
                
                $prodResponse = Http::asForm()->post($this->baseUrl . 'products', array_merge($this->getAuthParams(), [
                    'categoryId' => $cat['id']
                ]));

                if ($prodResponse->successful() && $prodResponse->json('response') != 0) {
                    foreach ($prodResponse->json('products') as $prod) {
                        $products[] = new ProductData(
                            id: (string) $prod['id'],
                            name: $prod['name'],
                            price: (float) $prod['price'],
                            currency: 'SAR',
                            category: $cat['name'],
                            available: (bool) ($prod['available'] ?? true),
                            metadata: [
                                'productId' => $prod['id'],
                                'categoryId' => $cat['id']
                            ],
                            raw: $prod
                        );
                    }
                }
            }
        }

        return $products;
    }

    public function purchase(TransactionData $data): TransactionData
    {
        $time = time();
        // Hashing: sha256(time + email + phone + secret)
        // Note: phone is often the merchant phone associated with the account
        $merchantPhone = $data->rawResponse['merchantPhone'] ?? ''; 
        $hash = hash('sha256', $time . $this->email . $merchantPhone . $this->apiSecret);

        $params = array_merge($this->getAuthParams(), [
            'productId' => $data->rawResponse['productId'] ?? '',
            'quantity' => 1,
            'referenceId' => $data->reference,
            'time' => $time,
            'hash' => $hash,
        ]);

        $response = Http::asForm()->post($this->baseUrl . 'create_order', $params);

        if ($response->failed() || $response->json('response') == 0) {
            throw DigitalServiceException::providerError(
                "LikeCard Purchase Failed: " . ($response->json('message') ?? 'Unknown Error'),
                (string) $response->status(),
                $response->json() ?? []
            );
        }

        $order = $response->json();
        return new TransactionData(
            transactionId: (string) ($order['orderId'] ?? ''),
            status: 'success',
            reference: $data->reference,
            cardNumber: $order['serials'][0]['serialCode'] ?? null,
            pinCode: $order['serials'][0]['pinCode'] ?? null,
            message: $order['message'] ?? 'Purchase successful',
            rawResponse: $order
        );
    }

    public function checkStatus(string $reference): TransactionData
    {
        // LikeCard uses orderId or referenceId to check status
        $response = Http::asForm()->post($this->baseUrl . 'orders/details', array_merge($this->getAuthParams(), [
            'referenceId' => $reference
        ]));

        if ($response->failed() || $response->json('response') == 0) {
            throw DigitalServiceException::providerError(
                "LikeCard Status Check Failed: " . ($response->json('message') ?? 'Unknown Error'),
                (string) $response->status(),
                $response->json() ?? []
            );
        }

        $order = $response->json();
        return new TransactionData(
            transactionId: (string) ($order['orderId'] ?? ''),
            status: 'success', // If we got here with response != 0, it's usually valid
            reference: $reference,
            cardNumber: $order['serials'][0]['serialCode'] ?? null,
            pinCode: $order['serials'][0]['pinCode'] ?? null,
            rawResponse: $order
        );
    }
}
