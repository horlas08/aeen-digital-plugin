<?php

namespace AeenDigital\DigitalServices\Tests\Unit;

use AeenDigital\DigitalServices\Facades\DigitalService;
use AeenDigital\DigitalServices\Tests\TestCase;
use Illuminate\Support\Facades\Http;
use AeenDigital\DigitalServices\DTOs\BalanceData;

class ReloadlyDriverTest extends TestCase
{
    public function test_it_can_fetch_balance()
    {
        Http::fake([
            'auth.reloadly.com/*' => Http::response(['access_token' => 'mock-token'], 200),
            'topups.reloadly.com/accounts/balance' => Http::response(['balance' => 100.50, 'currencyCode' => 'USD'], 200),
        ]);

        $balance = DigitalService::driver('reloadly')->getBalance();

        $this->assertInstanceOf(BalanceData::class, $balance);
        $this->assertEquals('100.5', $balance->amount);
        $this->assertEquals('USD', $balance->currency);
    }
}
