<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Artisan;
use App\Models\ServiceConfiguration;
use App\Models\Product;

class ManageDigitalServices extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-server-stack';
    protected static ?string $navigationLabel = 'Digital Services';
    protected static ?string $title = 'Manage Digital Services';
    protected static ?string $navigationGroup = 'Settings';
    protected static ?int $navigationSort = 10;

    protected static string $view = 'filament.pages.manage-digital-services';

    public $services = [];

    public function mount(): void
    {
        $this->loadServices();
    }

    public function loadServices(): void
    {
        $allDrivers = app('digital-service')->resolveAvailableDrivers();
        $configurations = ServiceConfiguration::all()->keyBy('driver');

        $services = [];
        foreach ($allDrivers as $driverName) {
            $config = $configurations->get($driverName);

            try {
                $driverInstance = app('digital-service')->driver($driverName);
                $capabilities = method_exists($driverInstance, 'adminCapabilities')
                    ? $driverInstance->adminCapabilities()
                    : [];
            } catch (\Throwable) {
                $capabilities = [];
            }

            // Count products whose meta->available_providers JSON contains this driver name.
            // We use a LIKE search on the raw meta JSON column — works for both SQLite and MySQL.
            $productCount = Product::where('type', 'digital')
                ->where('meta', 'like', "%\"{$driverName}\"%")
                ->count();

            $services[] = [
                'name'         => $driverName,
                'is_active'    => $config ? (bool) $config->is_active : true,
                'capabilities' => $capabilities,
                'stats'        => [
                    'products' => $productCount,
                ],
            ];
        }

        $this->services = $services;
    }

    public function toggleService(string $driverName): void
    {
        $config = ServiceConfiguration::firstOrCreate(['driver' => $driverName]);
        $config->is_active = !$config->is_active;
        $config->save();

        // Show/hide all products that belong to this driver
        Product::where('type', 'digital')
            ->where('meta', 'like', "%\"{$driverName}\"%")
            ->update(['is_activated' => $config->is_active]);

        $this->loadServices();

        \Filament\Notifications\Notification::make()
            ->title($config->is_active ? "{$driverName} enabled" : "{$driverName} disabled")
            ->success()
            ->send();
    }

    public function checkBalance(string $driverName): void
    {
        try {
            $driver = app('digital-service')->driver($driverName);
            if (method_exists($driver, 'checkBalance')) {
                $balance = $driver->checkBalance();

                \Filament\Notifications\Notification::make()
                    ->title("{$driverName} Balance")
                    ->body("Current Balance: {$balance->amount} {$balance->currency}")
                    ->success()
                    ->send();
            } else {
                \Filament\Notifications\Notification::make()
                    ->title('Balance Check Not Supported')
                    ->warning()
                    ->send();
            }
        } catch (\Throwable $e) {
            \Filament\Notifications\Notification::make()
                ->title('Balance Check Failed')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    /**
     * Sync catalog for a single driver.
     * Uses App\Models\Product so meta/provider_product_id/company_id are saved correctly.
     */
    public function syncDriver(string $driverName): void
    {
        try {
            Artisan::call('store:sync-catalog', ['--driver' => $driverName]);
            $output = trim(Artisan::output());

            \Filament\Notifications\Notification::make()
                ->title("Synced: {$driverName}")
                ->body($output ?: 'Done.')
                ->success()
                ->send();
        } catch (\Throwable $e) {
            \Filament\Notifications\Notification::make()
                ->title("Sync failed: {$driverName}")
                ->body($e->getMessage())
                ->danger()
                ->send();
        }

        $this->loadServices();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('syncCatalog')
                ->label('Sync All Providers')
                ->icon('heroicon-o-arrow-path')
                ->color('primary')
                ->requiresConfirmation()
                ->modalHeading('Sync All Active Providers')
                ->modalDescription('This will fetch products from all active API providers and update the catalog. Existing products will be updated (price, availability). No duplicates will be created.')
                ->action(function () {
                    Artisan::call('store:sync-catalog');

                    \Filament\Notifications\Notification::make()
                        ->title('Full Catalog Sync Complete')
                        ->body(trim(Artisan::output()) ?: 'Done.')
                        ->success()
                        ->send();

                    $this->loadServices();
                }),
        ];
    }
}
