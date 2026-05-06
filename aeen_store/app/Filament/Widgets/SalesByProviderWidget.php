<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use TomatoPHP\FilamentEcommerce\Models\OrderMeta;
use Illuminate\Support\Facades\DB;

class SalesByProviderWidget extends BaseWidget
{
    protected static ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        // Get success artifacts grouped by provider
        $providerStats = OrderMeta::where('key', 'like', 'fulfillment_artifact_%')
            ->get()
            ->map(function ($meta) {
                $data = json_decode($meta->value, true);
                return $data['provider'] ?? 'Unknown';
            })
            ->groupBy(fn ($p) => $p)
            ->map->count();

        $stats = [];
        foreach ($providerStats as $provider => $count) {
            $stats[] = Stat::make(ucfirst($provider) . ' Successes', $count)
                ->description('Total orders fulfilled by ' . $provider)
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success');
        }

        // Add failures
        $failures = OrderMeta::where('key', 'like', 'fulfillment_error_%')->count();
        if ($failures > 0) {
            $stats[] = Stat::make('Fulfillment Failures', $failures)
                ->description('Orders that required manual intervention')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger');
        }

        return $stats;
    }
}
