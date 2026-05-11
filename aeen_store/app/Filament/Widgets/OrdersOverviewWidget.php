<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use TomatoPHP\FilamentEcommerce\Models\Order;

class OrdersOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;
    protected static ?string $pollingInterval = null;

    protected function getStats(): array
    {
        try {
            $pending   = Order::where('status', 'pending')->count();
            $paid      = Order::where('status', 'paid')->count();
            $completed = Order::where('status', 'completed')->count();
            $failed    = Order::where('status', 'failed')->count();
            $revenue   = Order::where('is_payed', true)->sum('total');

            return [
                Stat::make('Pending Orders', number_format($pending))
                    ->description('Awaiting payment')
                    ->descriptionIcon('heroicon-m-clock')
                    ->color('warning'),

                Stat::make('Processing', number_format($paid))
                    ->description('Paid, fulfillment in progress')
                    ->descriptionIcon('heroicon-m-arrow-path')
                    ->color('info'),

                Stat::make('Completed', number_format($completed))
                    ->description('Successfully fulfilled')
                    ->descriptionIcon('heroicon-m-check-circle')
                    ->color('success'),

                Stat::make('Failed', number_format($failed))
                    ->description('Fulfillment failed — needs attention')
                    ->descriptionIcon('heroicon-m-x-circle')
                    ->color($failed > 0 ? 'danger' : 'gray'),

                Stat::make('Total Revenue', '$' . number_format($revenue, 2))
                    ->description('From all paid orders')
                    ->descriptionIcon('heroicon-m-currency-dollar')
                    ->color('success'),
            ];
        } catch (\Throwable $e) {
            return [
                Stat::make('Orders', 'Unavailable')
                    ->description($e->getMessage())
                    ->color('warning'),
            ];
        }
    }
}
