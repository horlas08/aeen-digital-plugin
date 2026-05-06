<?php

namespace App\Filament\Resources\DigitalProductResource\Pages;

use App\Filament\Resources\DigitalProductResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDigitalProducts extends ListRecords
{
    use ListRecords\Concerns\Translatable;

    protected static string $resource = DigitalProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('sync')
                ->label('Sync Catalog')
                ->icon('heroicon-o-arrow-path')
                ->color('info')
                ->action(function () {
                    \Illuminate\Support\Facades\Artisan::call('store:sync-catalog');
                    \Filament\Notifications\Notification::make()
                        ->title('Catalog Synced Successfully')
                        ->success()
                        ->send();
                })
                ->requiresConfirmation(),
            Actions\LocaleSwitcher::make(),
            Actions\CreateAction::make(),
        ];
    }
}
