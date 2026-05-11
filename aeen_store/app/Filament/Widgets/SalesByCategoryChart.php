<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class SalesByCategoryChart extends ChartWidget
{
    protected static ?string $heading = 'Sales by Category';
    protected static ?int $sort = 4;
    protected static ?string $pollingInterval = null;

    protected function getData(): array
    {
        try {
            // categories.name is a translatable JSON column — extract the 'en' key.
            // JSON_UNQUOTE(JSON_EXTRACT(...)) works on MySQL.
            // For SQLite we fall back to the raw JSON value and clean it up in PHP.
            $salesByCategory = DB::table('orders_items')
                ->join('products', 'orders_items.product_id', '=', 'products.id')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->select(
                    'categories.name as category_name',
                    DB::raw('SUM(orders_items.total) as total_sales')
                )
                ->groupBy('categories.id', 'categories.name')
                ->orderByDesc('total_sales')
                ->limit(8)
                ->get();

            $labels = $salesByCategory->map(function ($row) {
                // name is stored as {"en":"Gift Cards"} — decode and extract
                $decoded = json_decode($row->category_name, true);
                if (is_array($decoded)) {
                    return $decoded[app()->getLocale()] ?? $decoded['en'] ?? reset($decoded) ?? $row->category_name;
                }
                return $row->category_name;
            })->toArray();

            $data = $salesByCategory->pluck('total_sales')->map(fn ($v) => round((float) $v, 2))->toArray();

        } catch (\Throwable $e) {
            $labels = [];
            $data   = [];
        }

        if (empty($labels)) {
            return [
                'datasets' => [['label' => 'Total Sales ($)', 'data' => [0], 'backgroundColor' => ['#e2e8f0']]],
                'labels'   => ['No data yet'],
            ];
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Total Sales ($)',
                    'data'            => $data,
                    'backgroundColor' => [
                        '#14b8a6', '#0ea5e9', '#6366f1',
                        '#a855f7', '#ec4899', '#f59e0b',
                        '#ef4444', '#22c55e',
                    ],
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
