<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Artisan;
use App\Models\ServiceConfiguration;
use TomatoPHP\FilamentEcommerce\Models\Product;

class ManageDigitalServices extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-server-stack';
    protected static ?string $navigationLabel = 'Digital Services';
    protected static ?string $title = 'Manage Digital Services';
    protected static ?string $navigationGroup = 'Settings';
    protected static ?int $navigationSort = 10;

    protected static string $view = 'filament.pages.manage-digital-services';

    public $services = [];

    public function mount()
    {
        $this->loadServices();
    }

    public function loadServices()
    {
        $allDrivers = app('digital-service')->resolveAvailableDrivers();
        $configurations = ServiceConfiguration::all()->keyBy('driver');

        $services = [];
        foreach ($allDrivers as $driverName) {
            $config = $configurations->get($driverName);
            $driverInstance = app('digital-service')->driver($driverName);
            
            // Collect dynamic capabilities from driver
            $capabilities = method_exists($driverInstance, 'adminCapabilities') 
                ? $driverInstance->adminCapabilities() 
                : [];

            // Estimate stats
            $productCount = Product::where('meta->domain', 'like', "%{$driverName}%")->count();

            $services[] = [
                'name' => $driverName,
                'is_active' => $config ? $config->is_active : true,
                'capabilities' => $capabilities,
                'stats' => [
                    'products' => $productCount,
                ]
            ];
        }

        $this->services = $services;
    }

    public function toggleService($driverName)
    {
        $config = ServiceConfiguration::firstOrCreate(['driver' => $driverName]);
        $config->is_active = !$config->is_active;
        $config->save();

        // If disabled, hide associated products
        if (!$config->is_active) {
            Product::where('meta->domain', 'like', "%{$driverName}%")->update(['is_activated' => false]);
        } else {
            Product::where('meta->domain', 'like', "%{$driverName}%")->update(['is_activated' => true]);
        }

        $this->loadServices();
        
        \Filament\Notifications\Notification::make()
            ->title("Service updated")
            ->success()
            ->send();
    }

    public function checkBalance($driverName)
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
                    ->title("Balance Check Not Supported")
                    ->danger()
                    ->send();
            }
        } catch (\Throwable $e) {
            \Filament\Notifications\Notification::make()
                ->title("Balance Check Failed")
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    /**
     * Sync catalog for a single driver.
     * Updates existing products (price changes etc.) via updateOrCreate — no duplicates.
     */
    public function syncDriver(string $driverName): void
    {
        try {
            Artisan::call('store:sync-catalog', ['--driver' => $driverName]);
            $output = Artisan::output();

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
                ->label('Sync Catalog')
                ->icon('heroicon-o-arrow-path')
                ->color('primary')
                ->requiresConfirmation()
                ->action(function () {
                    Artisan::call('store:sync-catalog');
                    
                    \Filament\Notifications\Notification::make()
                        ->title('Catalog Synced Successfully')
                        ->body(Artisan::output())
                        ->success()
                        ->send();
                        
                    $this->loadServices();
                }),
        ];
    }
}
