<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action;

class CheckProviderBalances extends Command
{
    protected $signature = 'store:check-balances {--threshold=50 : Alert if balance drops below this USD value}';
    protected $description = 'Check all digital service provider wallet balances and alert if low.';

    public function handle(): int
    {
        $threshold = (float) $this->option('threshold');
        $drivers = config('digital-services.drivers', []);
        $alerts = [];

        $this->info("Checking provider balances (alert threshold: \${$threshold})...");

        foreach (array_keys($drivers) as $driverName) {
            try {
                $driver = app(\AeenDigital\DigitalServices\DigitalServicesManager::class)->driver($driverName);
                $balanceData = $driver->balance();
                $balance = $balanceData->balance ?? 0;
                $currency = $balanceData->currency ?? 'USD';

                $this->line(" • {$driverName}: {$balance} {$currency}");

                if ($balance < $threshold) {
                    $alerts[] = [
                        'driver' => $driverName,
                        'balance' => $balance,
                        'currency' => $currency,
                    ];
                    $this->warn("   ⚠ LOW BALANCE: {$driverName} has only {$balance} {$currency}");
                }
            } catch (\Throwable $e) {
                $this->error("   ✗ {$driverName}: Failed to fetch balance — " . $e->getMessage());
            }
        }

        if (count($alerts) > 0) {
            // Send Filament notification to all admin users
            $admins = \App\Models\User::whereHas('roles', fn($q) => $q->where('name', 'admin'))
                ->orWhere('email', config('app.admin_email'))
                ->get();

            foreach ($admins as $admin) {
                foreach ($alerts as $alert) {
                    Notification::make()
                        ->title('⚠ Low Provider Balance: ' . ucfirst($alert['driver']))
                        ->body("{$alert['driver']} wallet is at {$alert['balance']} {$alert['currency']} — below threshold of \${$threshold}.")
                        ->warning()
                        ->actions([
                            Action::make('view_balances')
                                ->label('View Dashboard')
                                ->url('/admin'),
                        ])
                        ->sendToDatabase($admin);
                }
            }

            $this->error(count($alerts) . ' provider(s) have low balance — admin notifications sent.');
            return self::FAILURE;
        }

        $this->info('✓ All provider balances are healthy.');
        return self::SUCCESS;
    }
}
