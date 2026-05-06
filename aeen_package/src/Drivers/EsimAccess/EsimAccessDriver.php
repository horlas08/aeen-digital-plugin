<?php

namespace AeenDigital\DigitalServices\Drivers\EsimAccess;

use AeenDigital\DigitalServices\Drivers\AbstractProvider;
use AeenDigital\DigitalServices\Contracts\Domains\EsimInterface;
use AeenDigital\DigitalServices\DTOs\ProductData;
use AeenDigital\DigitalServices\Ecommerce\Contracts\EcommerceProviderInterface;

class EsimAccessDriver extends AbstractProvider implements EcommerceProviderInterface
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

    /**
     * Pull live eSIM packages from EsimAccess API and normalize to ProductData.
     *
     * @return ProductData[]
     */
    public function adminCapabilities(): array
    {
        return array_merge(parent::adminCapabilities(), ['balance']);
    }

    public function checkBalance(): \AeenDigital\DigitalServices\DTOs\BalanceData
    {
        return $this->esim()->getBalance();
    }

    public function listCatalog(): array
    {
        try {
            $domain = $this->esim();
            $packages = $domain->getPackages(['type' => 'BASE']);

            $products = [];
            foreach ($packages as $pkg) {
                $name   = $pkg['packageName'] ?? ($pkg['name'] ?? 'eSIM Package');
                $slug   = $pkg['packageCode'] ?? ($pkg['slug'] ?? uniqid('esim-'));
                $price  = isset($pkg['price']) ? (float) ($pkg['price'] / 10000) : 0.0; // API uses micro-units
                $available = ($pkg['status'] ?? 'ENABLE') === 'ENABLE';

                $products[] = new ProductData(
                    id: 'esimaccess::' . $slug,
                    name: $name,
                    price: $price,
                    currency: 'USD',
                    category: 'esim',
                    available: $available,
                    metadata: [
                        'domain'       => 'esim',
                        'packageCode'  => $slug,
                        'duration'     => $pkg['duration'] ?? null,
                        'durationUnit' => $pkg['durationUnit'] ?? null,
                        'volume'       => $pkg['volume'] ?? null,
                        'speed'        => $pkg['speed'] ?? null,
                        'locationCode' => $pkg['locationCode'] ?? null,
                        'location'     => $pkg['location'] ?? null,
                        'smsStatus'    => $pkg['smsStatus'] ?? 0,
                    ],
                    raw: $pkg,
                );
            }

            return $products;
        } catch (\Throwable $e) {
            // If the API call fails (e.g. no credentials), return empty—don't crash sync
            \Illuminate\Support\Facades\Log::warning('EsimAccessDriver::listCatalog failed: ' . $e->getMessage());
            return [];
        }
    }
}
