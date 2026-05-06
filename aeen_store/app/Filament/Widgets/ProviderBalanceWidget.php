<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use AeenDigital\DigitalServices\DigitalServicesManager;
use Illuminate\Support\Facades\Log;

class ProviderBalanceWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $manager = app(DigitalServicesManager::class);
        $drivers = ['reloadly', 'likecard', 'wupex', 'yougotagift', 'esimaccess'];
        $stats = [];

        foreach ($drivers as $driverName) {
            try {
                $driver = $manager->driver($driverName);
                $balanceData = $driver->balance();
                
                $balance = $balanceData->balance ?? 0;
                $currency = $balanceData->currency ?? 'USD';

                $stats[] = Stat::make(ucfirst($driverName) . ' Balance', number_format($balance, 2) . ' ' . $currency)
                    ->description('Available wallet balance')
                    ->descriptionIcon('heroicon-m-wallet')
                    ->color($balance < 50 ? 'danger' : 'success');

            } catch (\Throwable $e) {
                Log::warning("Widget: Failed to fetch balance for {$driverName}: " . $e->getMessage());
                // Skip if driver fails or not configured
            }
        }

        return $stats;
    }
}
