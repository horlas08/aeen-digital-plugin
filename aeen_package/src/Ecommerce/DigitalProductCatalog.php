<?php

namespace AeenDigital\DigitalServices\Ecommerce;

use AeenDigital\DigitalServices\DTOs\ProductData;
use AeenDigital\DigitalServices\Ecommerce\Contracts\EcommerceProviderInterface;
use AeenDigital\DigitalServices\Managers\DigitalServiceManager;
use Illuminate\Support\Str;
use Psr\Log\LoggerInterface;

/**
 * Fetches the product catalog from every registered driver that implements
 * EcommerceProviderInterface, then merges products with the same identity
 * (category + normalized name) into a single entry with all available
 * providers listed in `meta.available_providers`.
 *
 * The display price is the lowest price across all providers.
 */
class DigitalProductCatalog
{
    public function __construct(
        protected DigitalServiceManager $manager,
        protected LoggerInterface $logger,
    ) {}

    /**
     * Return the merged catalog.
     *
     * @param  string[]|null  $drivers  Restrict to specific drivers (null = all)
     * @return ProductData[]
     */
    public function fetch(?array $drivers = null): array
    {
        $raw = $this->collectFromDrivers($drivers);

        return $this->merge($raw);
    }

    /**
     * Collect all ProductData from every eligible driver.
     *
     * @param  string[]|null  $drivers
     * @return array<string, ProductData[]>  Map of driver-name => ProductData[]
     */
    protected function collectFromDrivers(?array $drivers): array
    {
        $available = $this->manager->resolveAvailableDrivers();

        if ($drivers !== null) {
            $available = array_intersect($available, $drivers);
        }

        $result = [];

        foreach ($available as $driverName) {
            try {
                $driver = $this->manager->driver($driverName);

                if (! ($driver instanceof EcommerceProviderInterface)) {
                    continue;
                }

                $result[$driverName] = $driver->listCatalog();
            } catch (\Throwable $e) {
                $this->logger->warning("DigitalProductCatalog: driver [{$driverName}] failed during catalog fetch.", [
                    'driver' => $driverName,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $result;
    }

    /**
     * Merge products with the same (category, slug-of-name) across drivers.
     *
     * @param  array<string, ProductData[]>  $byDriver
     * @return ProductData[]
     */
    protected function merge(array $byDriver): array
    {
        /** @var array<string, array{base: ProductData, providers: array}> $groups */
        $groups = [];

        foreach ($byDriver as $driverName => $products) {
            foreach ($products as $product) {
                $key = $this->mergeKey($product);

                if (! isset($groups[$key])) {
                    $groups[$key] = [
                        'base' => $product,
                        'providers' => [],
                    ];
                }

                $groups[$key]['providers'][] = [
                    'driver' => $driverName,
                    'product_id' => $product->id,
                    'price' => $product->price,
                    'currency' => $product->currency,
                ];
            }
        }

        $merged = [];

        foreach ($groups as $group) {
            /** @var ProductData $base */
            $base = $group['base'];
            $providers = $group['providers'];

            // Best price = lowest across all providers (converted naively if same currency)
            $bestPrice = min(array_column($providers, 'price'));

            $merged[] = new ProductData(
                id: $this->mergeKey($base),
                name: $base->name,
                price: $bestPrice,
                currency: $base->currency,
                category: $base->category,
                available: $base->available,
                metadata: array_merge($base->metadata, [
                    'available_providers' => $providers,
                    'provider_count' => count($providers),
                ]),
                raw: $base->raw,
            );
        }

        return $merged;
    }

    /**
     * Build a stable merge key from category + normalized name.
     */
    protected function mergeKey(ProductData $product): string
    {
        return Str::slug($product->category) . '::' . Str::slug($product->name);
    }
}
