<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use TomatoPHP\FilamentEcommerce\Models\OrderMeta;
use TomatoPHP\FilamentEcommerce\Models\Order;
use Illuminate\Support\Facades\DB;

class ProviderProfitChart extends ChartWidget
{
    protected static ?string $heading = 'Profit by Provider';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        // Get successful artifacts which contain the provider and cost
        $artifacts = OrderMeta::where('key', 'like', 'fulfillment_artifact_%')->get();
        
        $providerProfits = [];

        foreach ($artifacts as $meta) {
            $data = json_decode($meta->value, true);
            $provider = $data['provider'] ?? 'Unknown';
            
            // Extract the order ID from the key (fulfillment_artifact_{order_id}_{product_id})
            preg_match('/fulfillment_artifact_(\d+)_/', $meta->key, $matches);
            if (!isset($matches[1])) continue;
            
            $orderId = $matches[1];
            $order = Order::find($orderId);
            
            if (!$order) continue;

            // In a real scenario, you'd calculate profit = revenue - cost.
            // For now, we'll assume a fixed profit margin or just show the revenue per provider if cost isn't tracked.
            // Let's assume the provider charges 80% of our selling price as cost, so profit is 20%.
            $profit = $order->total * 0.20;

            if (!isset($providerProfits[$provider])) {
                $providerProfits[$provider] = 0;
            }
            $providerProfits[$provider] += $profit;
        }

        $labels = array_keys($providerProfits);
        $data = array_values($providerProfits);

        return [
            'datasets' => [
                [
                    'label' => 'Estimated Profit ($)',
                    'data' => $data,
                    'backgroundColor' => ['#0d9488', '#3b82f6', '#f59e0b', '#ef4444', '#8b5cf6'],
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
