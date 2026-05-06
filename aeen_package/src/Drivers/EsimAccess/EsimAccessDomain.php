<?php

namespace AeenDigital\DigitalServices\Drivers\EsimAccess;

use AeenDigital\DigitalServices\Contracts\Domains\EsimInterface;
use AeenDigital\DigitalServices\DTOs\BalanceData;
use AeenDigital\DigitalServices\DTOs\TransactionData;
use AeenDigital\DigitalServices\Exceptions\DigitalServiceException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class EsimAccessDomain implements EsimInterface
{
    protected string $accessCode;
    protected string $secretKey;
    protected string $baseUrl = 'https://api.esimaccess.com';

    public function __construct(array $config)
    {
        $this->accessCode = $config['access_code'] ?? '';
        $this->secretKey = $config['secret_key'] ?? '';
    }

    protected function getHeaders(array $payload = []): array
    {
        $timestamp = (string) (time() * 1000); // milliseconds
        $requestId = Str::uuid()->toString();
        $signature = $this->generateSignature($payload, $timestamp, $requestId);

        return [
            'RT-AccessCode' => $this->accessCode,
            'RT-Timestamp' => $timestamp,
            'RT-RequestID' => $requestId,
            'RT-Signature' => $signature,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    protected function generateSignature(array $payload, string $timestamp, string $requestId): string
    {
        $body = empty($payload) ? '' : json_encode($payload);
        $data = $body . $timestamp . $requestId . $this->secretKey;
        return hash('sha256', $data);
    }

    public function getBalance(): BalanceData
    {
        $response = Http::withHeaders($this->getHeaders())
            ->post($this->baseUrl . '/api/v1/open/balance/query');

        if ($response->failed() || $response->json('errorCode') !== '0') {
            throw DigitalServiceException::providerError("EsimAccess Balance Failed", $response->json('errorCode', '9999'), $response->json());
        }

        return new BalanceData(
            amount: (string) ($response->json('obj.balance') / 10000), // Normalize pricing
            currency: $response->json('obj.currency', 'USD'),
            raw: $response->json()
        );
    }

    public function getPackages(array $filters = []): array
    {
        $response = Http::withHeaders($this->getHeaders($filters))
            ->post($this->baseUrl . '/api/v1/open/package/list', $filters);

        // API sometimes wraps lists in obj.packageList or similar. Let's return obj.
        // Actually, if it's a list, it might be in obj.packageList
        return $response->json('obj.packageList') ?? $response->json('obj') ?? [];
    }

    public function order(array $payload): TransactionData
    {
        $response = Http::withHeaders($this->getHeaders($payload))
            ->post($this->baseUrl . '/api/v1/open/esim/order', $payload);

        if ($response->failed() || $response->json('errorCode') !== '0') {
            throw DigitalServiceException::providerError("EsimAccess Order Failed", $response->json('errorCode', '9999'), $response->json());
        }

        $order = $response->json('obj');
        return new TransactionData(
            transactionId: (string) ($order['esimTranNo'] ?? ''),
            status: 'success',
            reference: $payload['transactionId'] ?? '',
            rawResponse: $response->json()
        );
    }

    public function query(string $iccid): TransactionData
    {
        $payload = ['iccid' => $iccid];
        $response = Http::withHeaders($this->getHeaders($payload))
            ->post($this->baseUrl . '/api/v1/open/esim/query', $payload);

        if ($response->failed()) {
            throw DigitalServiceException::providerError("EsimAccess Query Failed", (string) $response->status());
        }

        $data = $response->json('obj');
        return new TransactionData(
            transactionId: (string) ($data['esimTranNo'] ?? $iccid),
            status: $this->mapStatus($data['esimStatus'] ?? ''),
            reference: $iccid,
            rawResponse: $data
        );
    }

    public function topup(array $payload): TransactionData
    {
        $response = Http::withHeaders($this->getHeaders($payload))
            ->post($this->baseUrl . '/api/v1/open/esim/topup', $payload);

        if ($response->failed() || $response->json('errorCode') !== '0') {
            throw DigitalServiceException::providerError("EsimAccess Topup Failed", $response->json('errorCode', '9999'), $response->json());
        }

        return new TransactionData(
            transactionId: (string) ($response->json('obj.esimTranNo')),
            status: 'success',
            reference: $payload['transactionId'] ?? '',
            rawResponse: $response->json()
        );
    }

    public function getUsage(string $iccid): array
    {
        $payload = ['iccids' => [$iccid]];
        $response = Http::withHeaders($this->getHeaders($payload))
            ->post($this->baseUrl . '/api/v1/open/esim/usage/query', $payload);

        return $response->json('obj') ?? [];
    }

    public function suspend(string $iccid): bool
    {
        $payload = ['iccid' => $iccid];
        $response = Http::withHeaders($this->getHeaders($payload))
            ->post($this->baseUrl . '/api/v1/open/esim/suspend', $payload);

        return $response->json('errorCode') === '0';
    }

    public function unsuspend(string $iccid): bool
    {
        $payload = ['iccid' => $iccid];
        $response = Http::withHeaders($this->getHeaders($payload))
            ->post($this->baseUrl . '/api/v1/open/esim/unsuspend', $payload);

        return $response->json('errorCode') === '0';
    }

    public function revoke(string $iccid): bool
    {
        $payload = ['iccid' => $iccid];
        $response = Http::withHeaders($this->getHeaders($payload))
            ->post($this->baseUrl . '/api/v1/open/esim/revoke', $payload);

        return $response->json('errorCode') === '0';
    }

    public function sendSms(string $iccid, string $message): bool
    {
        $payload = ['iccid' => $iccid, 'message' => $message];
        $response = Http::withHeaders($this->getHeaders($payload))
            ->post($this->baseUrl . '/api/v1/open/esim/sendSms', $payload);

        return $response->json('errorCode') === '0';
    }

    protected function mapStatus(string $status): string
    {
        return match (strtoupper($status)) {
            'GOT_RESOURCE', 'IN_USE' => 'success',
            'USED_UP', 'USED_EXPIRED' => 'completed',
            'CANCEL' => 'cancelled',
            'SUSPENDED' => 'suspended',
            default => 'pending',
        };
    }
}
