<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use TomatoPHP\FilamentEcommerce\Models\OrderMeta;
use TomatoPHP\FilamentEcommerce\Models\Order;

class ProviderProfitChart extends ChartWidget
{
    protected static ?string $heading = 'Revenue by Domain';
    protected static ?int $sort = 3;
    protected static ?string $pollingInterval = null;

    protected function getData(): array
    {
        try {
            $artifacts = OrderMeta::where('key', 'like', 'fulfillment_artifact_%')
                ->with('order')
                ->get();

            $domainRevenue = [];

            foreach ($artifacts as $meta) {
                $data   = json_decode($meta->value, true);
                $domain = $data['domain'] ?? 'unknown';

                // Use the order total as revenue — one artifact per order item unit
                $order = $meta->order;
                if (!$order) {
                    continue;
                }

                // Divide order total by number of artifacts for that order to avoid double-counting
                $artifactCount = OrderMeta::where('order_id', $order->id)
                    ->where('key', 'like', 'fulfillment_artifact_%')
                    ->count();

                $share = $artifactCount > 0 ? $order->total / $artifactCount : 0;

                $domainRevenue[$domain] = ($domainRevenue[$domain] ?? 0) + $share;
            }

            arsort($domainRevenue);

            $labels = array_map(
                fn ($d) => ucfirst(str_replace('_', ' ', $d)),
                array_keys($domainRevenue)
            );
            $data = array_map(fn ($v) => round($v, 2), array_values($domainRevenue));

        } catch (\Throwable $e) {
            $labels = ['No data'];
            $data   = [0];
        }

        if (empty($labels)) {
            $labels = ['No data yet'];
            $data   = [0];
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Revenue ($)',
                    'data'            => $data,
                    'backgroundColor' => [
                        '#0d9488', '#3b82f6', '#f59e0b',
                        '#ef4444', '#8b5cf6', '#22c55e',
                    ],
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
