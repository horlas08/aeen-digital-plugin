<?php

namespace App\Filament\Resources\DigitalProductResource\Pages;

use App\Filament\Resources\DigitalProductResource;
use Filament\Resources\Pages\Page;
use AeenDigital\DigitalServices\Facades\DigitalService;
use AeenDigital\DigitalServices\Managers\DigitalServiceManager;

class ProviderDashboard extends Page
{
    protected static string $resource = DigitalProductResource::class;

    protected static string $view = 'filament.resources.digital-product-resource.pages.provider-dashboard';

    protected static ?string $title = 'Providers & Catalog Dashboard';

    public array $providerBalances = [];

    public function mount()
    {
        /** @var DigitalServiceManager $manager */
        $manager = app('digital-service');
        $drivers = $manager->resolveAvailableDrivers();

        foreach ($drivers as $driver) {
            try {
                $instance = $manager->driver($driver);
                // Attempt to get balance if airtime or other domains support it
                $balanceData = null;
                if (method_exists($instance, 'airtime')) {
                    $balanceData = $instance->airtime()->getBalance();
                } elseif (method_exists($instance, 'giftcards')) {
                    $balanceData = $instance->giftcards()->getBalance();
                }

                $this->providerBalances[$driver] = [
                    'status' => 'OK',
                    'balance' => $balanceData ? $balanceData->balance : 'N/A',
                    'currency' => $balanceData ? $balanceData->currency : '',
                ];
            } catch (\Throwable $e) {
                $this->providerBalances[$driver] = [
                    'status' => 'Error: ' . $e->getMessage(),
                    'balance' => '-',
                    'currency' => '',
                ];
            }
        }
    }

    public function syncCatalog()
    {
        // Execute the artisan command
        \Illuminate\Support\Facades\Artisan::call('store:sync-catalog');
        
        $output = \Illuminate\Support\Facades\Artisan::output();
        
        \Filament\Notifications\Notification::make()
            ->title('Sync Complete')
            ->body(nl2br(e($output)))
            ->success()
            ->send();
    }
}
