<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestEsimAccess extends Command
{
    protected $signature = 'esim:test';
    protected $description = 'Test EsimAccess API connection';

    public function handle(): int
    {
        $this->info('Testing EsimAccess connection...');

        try {
            $driver = app('digital-service')->driver('esimaccess');
            $domain = $driver->esim();

            // Test balance
            $balance = $domain->getBalance();
            $this->info("Balance: {$balance->amount} {$balance->currency}");

            // Test packages
            $packages = $domain->getPackages([]);
            $this->info("Packages (no filter): " . count($packages));

            if (count($packages) > 0) {
                $first = $packages[0];
                $this->table(
                    ['Key', 'Value'],
                    collect($first)->take(10)->map(fn($v, $k) => [$k, is_array($v) ? json_encode($v) : $v])->values()->toArray()
                );
            } else {
                $this->warn('No packages returned. Trying with type=BASE...');
                $typed = $domain->getPackages(['type' => 'BASE']);
                $this->info("Packages (type=BASE): " . count($typed));
            }

        } catch (\AeenDigital\DigitalServices\Exceptions\DigitalServiceException $e) {
            $this->error('Digital Service Failed: ' . $e->getMessage());
            $this->error('Code: ' . $e->getProviderCode());
            $this->info(json_encode($e->getProviderResponse(), JSON_PRETTY_PRINT));
            return Command::FAILURE;
        } catch (\Throwable $e) {
            $this->error('Failed: ' . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
