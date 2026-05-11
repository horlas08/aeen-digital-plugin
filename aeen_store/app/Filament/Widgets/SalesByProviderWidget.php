<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use TomatoPHP\FilamentEcommerce\Models\OrderMeta;

class SalesByProviderWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    // Removed polling — repeated Livewire re-renders on the dashboard
    // can cause CSRF token mismatches ("page expired") on slow connections.
    protected static ?string $pollingInterval = null;

    protected function getStats(): array
    {
        try {
            // Count successful fulfillments grouped by the 'domain' field in the artifact
            $artifacts = OrderMeta::where('key', 'like', 'fulfillment_artifact_%')->get();

            $domainCounts = $artifacts
                ->map(fn ($meta) => json_decode($meta->value, true)['domain'] ?? 'unknown')
                ->groupBy(fn ($d) => $d)
                ->map->count();

            $stats = [];
            $colors = [
                'esim'          => 'info',
                'giftcards'     => 'success',
                'airtime'       => 'warning',
                'utility'       => 'primary',
                'aeen_giftcard' => 'success',
                'unknown'       => 'gray',
            ];

            foreach ($domainCounts as $domain => $count) {
                $stats[] = Stat::make(
                    ucfirst(str_replace('_', ' ', $domain)) . ' Orders',
                    number_format($count)
                )
                    ->description('Fulfilled orders')
                    ->descriptionIcon('heroicon-m-check-circle')
                    ->color($colors[$domain] ?? 'gray');
            }

            // Failures
            $failures = OrderMeta::where('key', 'like', 'fulfillment_error_%')->count();
            if ($failures > 0) {
                $stats[] = Stat::make('Fulfillment Failures', number_format($failures))
                    ->description('Orders that need attention')
                    ->descriptionIcon('heroicon-m-x-circle')
                    ->color('danger');
            }

            if (empty($stats)) {
                $stats[] = Stat::make('Fulfillments', '0')
                    ->description('No orders fulfilled yet')
                    ->color('gray');
            }

        } catch (\Throwable $e) {
            $stats = [
                Stat::make('Fulfillment Stats', 'Unavailable')
                    ->description($e->getMessage())
                    ->color('warning'),
            ];
        }

        return $stats;
    }
}
