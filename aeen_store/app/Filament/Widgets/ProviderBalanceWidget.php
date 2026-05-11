<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use AeenDigital\DigitalServices\Managers\DigitalServiceManager;
use Illuminate\Support\Facades\Log;

class ProviderBalanceWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    // No polling — balance checks hit external APIs and can be slow/fail
    protected static ?string $pollingInterval = null;

    protected function getStats(): array
    {
        try {
            $manager = app('digital-service');
        } catch (\Throwable $e) {
            return [
                Stat::make('Provider Balances', 'Unavailable')
                    ->description('Digital service manager not available')
                    ->color('warning'),
            ];
        }

        $drivers = $manager->resolveAvailableDrivers();
        $stats   = [];

        foreach ($drivers as $driverName) {
            try {
                $driver      = $manager->driver($driverName);
                $balanceData = null;

                // Try airtime balance first, then giftcards
                if (method_exists($driver, 'airtime') && method_exists($driver->airtime(), 'getBalance')) {
                    $balanceData = $driver->airtime()->getBalance();
                } elseif (method_exists($driver, 'giftcards') && method_exists($driver->giftcards(), 'getBalance')) {
                    $balanceData = $driver->giftcards()->getBalance();
                }

                if ($balanceData) {
                    $balance  = $balanceData->balance ?? 0;
                    $currency = $balanceData->currency ?? 'USD';

                    $stats[] = Stat::make(ucfirst($driverName) . ' Balance', number_format($balance, 2) . ' ' . $currency)
                        ->description('Available wallet balance')
                        ->descriptionIcon('heroicon-m-wallet')
                        ->color($balance < 50 ? 'danger' : 'success');
                }
            } catch (\Throwable $e) {
                Log::warning("ProviderBalanceWidget: failed for {$driverName}: " . $e->getMessage());
                // Skip unconfigured or failing drivers silently
            }
        }

        if (empty($stats)) {
            $stats[] = Stat::make('Provider Balances', 'N/A')
                ->description('No balance data available — providers may not support balance checks')
                ->color('gray');
        }

        return $stats;
    }
}
