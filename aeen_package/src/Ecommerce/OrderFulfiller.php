<?php

namespace AeenDigital\DigitalServices\Ecommerce;

use AeenDigital\DigitalServices\DTOs\TransactionData;
use AeenDigital\DigitalServices\Ecommerce\Exceptions\FulfillmentException;
use AeenDigital\DigitalServices\Managers\DigitalServiceManager;
use Psr\Log\LoggerInterface;
use Throwable;

/**
 * Fulfils a digital product order against the best available provider.
 *
 * Provider selection strategy:
 *  1. Read `meta.available_providers` from the product (set during catalog sync).
 *  2. Sort by price ascending (cheapest first).
 *  3. Attempt fulfilment; on failure move to next provider.
 *  4. Throw FulfillmentException if every provider fails.
 *
 * The `$payload` array must contain at minimum:
 *   - `domain`       : 'airtime' | 'giftcards' | 'esim' | 'utility'
 *   - `recipient`    : phone number or email depending on domain
 *   - `amount`       : float (for variable-denomination products)
 *   - `product_meta` : the product's `meta` array (contains `available_providers`)
 *   - `reference`    : unique client-side reference (order UUID etc.)
 *   - All domain-specific fields (e.g. `country_code`, `operator_id`, etc.)
 */
class OrderFulfiller
{
    public function __construct(
        protected DigitalServiceManager $manager,
        protected LoggerInterface $logger,
    ) {}

    /**
     * Attempt fulfilment, trying each provider in cheapest-first order.
     *
     * @param  array<string, mixed>  $payload
     */
    public function fulfil(array $payload): TransactionData
    {
        $domain = $payload['domain'] ?? throw new \InvalidArgumentException('Payload must include a domain.');
        $providers = $payload['product_meta']['available_providers'] ?? [];

        if (empty($providers)) {
            throw new \InvalidArgumentException('No available providers in product meta. Run catalog sync first.');
        }

        // Sort cheapest first
        usort($providers, fn ($a, $b) => $a['price'] <=> $b['price']);

        $errors = [];

        foreach ($providers as $provider) {
            $driverName = $provider['driver'];
            $providerPayload = array_merge($payload, [
                'provider_product_id' => $provider['product_id'],
            ]);

            try {
                $result = $this->dispatchToDomain($driverName, $domain, $providerPayload);

                $this->logger->info("OrderFulfiller: fulfilled via [{$driverName}].", [
                    'driver' => $driverName,
                    'domain' => $domain,
                    'reference' => $payload['reference'] ?? null,
                    'transaction_id' => $result->transactionId,
                ]);

                return $result;
            } catch (Throwable $e) {
                $this->logger->warning("OrderFulfiller: provider [{$driverName}] failed.", [
                    'driver' => $driverName,
                    'domain' => $domain,
                    'error' => $e->getMessage(),
                ]);

                $errors[$driverName] = $e->getMessage();
            }
        }

        throw new FulfillmentException($errors);
    }

    /**
     * Route to the correct domain method on the chosen driver.
     *
     * @param  array<string, mixed>  $payload
     */
    protected function dispatchToDomain(string $driverName, string $domain, array $payload): TransactionData
    {
        $driver = $this->manager->driver($driverName);

        return match ($domain) {
            'airtime' => $driver->airtime()->topup($payload),
            'giftcards' => $driver->giftcards()->order($payload),
            'esim' => $driver->esim()->order($payload),
            'utility' => $driver->utility()->pay($payload),
            default => throw new \InvalidArgumentException("Unknown domain [{$domain}]."),
        };
    }
}
