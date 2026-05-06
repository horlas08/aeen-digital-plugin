<?php

namespace AeenDigital\DigitalServices\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \AeenDigital\DigitalServices\Contracts\ProviderInterface driver(string $driver = null)
 * @method static \AeenDigital\DigitalServices\DTOs\BalanceData getBalance()
 * @method static array getProducts(?string $type = null)
 * @method static \AeenDigital\DigitalServices\DTOs\TransactionData purchase(\AeenDigital\DigitalServices\DTOs\TransactionData $data)
 * @method static \AeenDigital\DigitalServices\DTOs\TransactionData checkStatus(string $reference)
 *
 * @see \AeenDigital\DigitalServices\Managers\DigitalServiceManager
 */
class DigitalService extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'digital-service';
    }
}
