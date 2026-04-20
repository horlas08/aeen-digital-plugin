<?php

namespace AeenDigital\DigitalServices\Tests\Feature;

use AeenDigital\DigitalServices\Tests\TestCase;
use AeenDigital\DigitalServices\Facades\DigitalService;
use Illuminate\Support\Facades\Http;

class ProviderIntegrationTest extends TestCase
{
    protected function getEnvironmentSetUp($app)
    {
        parent::getEnvironmentSetUp($app);

        config()->set('digital-services.providers.wupex', [
            'api_key' => 'test-key',
            'merchant_code' => 'test-merch',
            'sandbox' => true
        ]);
    }

    /** @test */
    public function wupex_get_balance_is_successful()
    {
        Http::fake([
            'sandbox-service.wupex.com/api/customer/balance' => Http::response([
                'status' => 'success',
                'data' => [
                    'combined_balance' => 150.50,
                    'currency' => 'USD',
                    'credit_limit' => 1000
                ]
            ], 200)
        ]);

        $balance = DigitalService::driver('wupex')->giftcards()->getBalance();

        $this->assertEquals('150.5', $balance->amount);
        $this->assertEquals('USD', $balance->currency);
    }

    /** @test */
    public function wupex_order_pull_codes_is_successful()
    {
        Http::fake([
            'sandbox-service.wupex.com/api/order/pull-codes' => Http::response([
                'status' => 'success',
                'data' => [
                    'order_id' => 'ORD-123',
                ]
            ], 200)
        ]);

        $transaction = DigitalService::driver('wupex')->giftcards()->order([
            'product_id' => 'PU-US-10',
            'quantity' => 1,
            'custom_id' => 'my-ref-1'
        ]);

        $this->assertEquals('ORD-123', $transaction->transactionId);
        $this->assertEquals('success', $transaction->status);
    }
}
