<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use TomatoPHP\FilamentEcommerce\Models\OrdersItem;
use Illuminate\Support\Facades\DB;

class SalesByCategoryChart extends ChartWidget
{
    protected static ?string $heading = 'Sales by Category';
    protected static ?int $sort = 4;

    protected function getData(): array
    {
        // Join orders_items with products and categories to get sales by category
        $salesByCategory = DB::table('orders_items')
            ->join('products', 'orders_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name as category_name', DB::raw('SUM(orders_items.total) as total_sales'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_sales')
            ->limit(5)
            ->get();

        $labels = $salesByCategory->pluck('category_name')->toArray();
        $data = $salesByCategory->pluck('total_sales')->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Total Sales ($)',
                    'data' => $data,
                    'backgroundColor' => ['#14b8a6', '#0ea5e9', '#6366f1', '#a855f7', '#ec4899'],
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
