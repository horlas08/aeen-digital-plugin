<?php

namespace AeenDigital\DigitalServices\Ecommerce\Exceptions;

use RuntimeException;

class FulfillmentException extends RuntimeException
{
    /** @var array<string, string> */
    protected array $providerErrors = [];

    /**
     * @param  array<string, string>  $providerErrors  Map of driver-name => error message
     */
    public function __construct(array $providerErrors, string $message = '')
    {
        $this->providerErrors = $providerErrors;

        $detail = implode('; ', array_map(
            fn (string $driver, string $err) => "{$driver}: {$err}",
            array_keys($providerErrors),
            $providerErrors
        ));

        parent::__construct($message ?: "All providers failed to fulfil the order. [{$detail}]");
    }

    /**
     * @return array<string, string>
     */
    public function getProviderErrors(): array
    {
        return $this->providerErrors;
    }
}
