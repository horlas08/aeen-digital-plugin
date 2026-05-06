<?php

namespace AeenDigital\DigitalServices\Ecommerce\Contracts;

use AeenDigital\DigitalServices\DTOs\ProductData;

/**
 * Drivers MAY implement this interface to participate in catalog sync.
 * Drivers that do not implement it are silently skipped during sync.
 */
interface EcommerceProviderInterface
{
    /**
     * Return a flat list of all purchasable products this driver offers.
     * Results are normalized to ProductData so merging is automatic.
     *
     * @return ProductData[]
     */
    public function listCatalog(): array;
}
