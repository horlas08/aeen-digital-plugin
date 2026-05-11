<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use TomatoPHP\FilamentEcommerce\Models\Order;
use Illuminate\Support\Facades\DB;

class OrdersTrendChart extends ChartWidget
{
    protected static ?string $heading = 'Orders — Last 30 Days';
    protected static ?int $sort = 2;
    protected static ?string $pollingInterval = null;
    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        try {
            // Build a 30-day series using raw SQL — avoids the Trend package entirely
            $rows = DB::table('orders')
                ->selectRaw("DATE(created_at) as day, status, COUNT(*) as total")
                ->where('created_at', '>=', now()->subDays(29)->startOfDay())
                ->groupByRaw("DATE(created_at), status")
                ->orderBy('day')
                ->get();

            // Build date labels for the last 30 days
            $dates = collect();
            for ($i = 29; $i >= 0; $i--) {
                $dates->push(now()->subDays($i)->format('Y-m-d'));
            }

            $statuses = ['pending', 'paid', 'completed', 'failed'];
            $colors   = [
                'pending'   => '#f59e0b',
                'paid'      => '#3b82f6',
                'completed' => '#10b981',
                'failed'    => '#ef4444',
            ];

            // Index rows by day+status
            $indexed = [];
            foreach ($rows as $row) {
                $indexed[$row->day][$row->status] = $row->total;
            }

            $datasets = [];
            foreach ($statuses as $status) {
                $data = $dates->map(fn ($d) => $indexed[$d][$status] ?? 0)->toArray();
                // Skip statuses with no data at all
                if (array_sum($data) === 0) {
                    continue;
                }
                $datasets[] = [
                    'label'           => ucfirst($status),
                    'data'            => $data,
                    'borderColor'     => $colors[$status],
                    'backgroundColor' => $colors[$status] . '33', // 20% opacity fill
                    'fill'            => true,
                    'tension'         => 0.3,
                ];
            }

            if (empty($datasets)) {
                $datasets[] = [
                    'label' => 'No orders yet',
                    'data'  => array_fill(0, 30, 0),
                ];
            }

            return [
                'datasets' => $datasets,
                'labels'   => $dates->map(fn ($d) => date('M j', strtotime($d)))->toArray(),
            ];

        } catch (\Throwable $e) {
            return [
                'datasets' => [['label' => 'Error', 'data' => [0]]],
                'labels'   => ['Error: ' . $e->getMessage()],
            ];
        }
    }

    protected function getType(): string
    {
        return 'line';
    }
}
