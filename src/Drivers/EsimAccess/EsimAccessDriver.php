<?php

namespace AeenDigital\DigitalServices\Drivers\EsimAccess;

use AeenDigital\DigitalServices\Drivers\AbstractProvider;
use AeenDigital\DigitalServices\Contracts\Domains\EsimInterface;
use AeenDigital\DigitalServices\Drivers\EsimAccess\EsimAccessDomain;

class EsimAccessDriver extends AbstractProvider
{
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    /**
     * Get the eSIM domain.
     */
    public function esim(): EsimInterface
    {
        return new EsimAccessDomain($this->config);
    }
}
