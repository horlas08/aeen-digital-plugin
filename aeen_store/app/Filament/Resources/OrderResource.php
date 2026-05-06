<?php

namespace App\Filament\Resources;

use TomatoPHP\FilamentEcommerce\Filament\Resources\OrderResource as VendorOrderResource;
use Filament\Tables\Table;
use Filament\Forms\Form;
use Filament\Forms;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use App\Jobs\FulfillDigitalOrder;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\ImageEntry;
use App\Services\GiftCardService;
use Filament\Forms\Components\TextInput;
use App\Filament\Resources\OrderResource\Pages;

class OrderResource extends VendorOrderResource
{
    public static function form(Form $form): Form
    {
        return parent::form($form)
            ->schema([
                \Filament\Forms\Components\Section::make('Order Items')
                    ->schema([
                        \Filament\Forms\Components\Repeater::make('items')
                            ->relationship('ordersItems')
                            ->schema([
                                \Filament\Forms\Components\Select::make('product_id')
                                    ->label('Product')
                                    ->options(\App\Models\Product::pluck('name', 'id'))
                                    ->required()
                                    ->reactive()
                                    ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('options', [])),
                                \Filament\Forms\Components\Select::make('options')
                                    ->label('Variant / Option')
                                    ->options(function (Forms\Get $get) {
                                        $product = \App\Models\Product::find($get('product_id'));
                                        if (!$product || !$product->has_options) return [];

                                        $productOptions = $product->meta['options'] ?? [];
                                        $options = [];
                                        foreach ($productOptions as $option) {
                                            foreach (($option['values'] ?? []) as $value) {
                                                $price = $value['has_custom_price'] ? " ($" . $value['price'] . ")" : "";
                                                $options[$value['value']] = $option['name'] . ": " . $value['value'] . $price;
                                            }
                                        }
                                        return $options;
                                    })
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, Forms\Get $get, Forms\Set $set) {
                                        $product = \App\Models\Product::find($get('product_id'));
                                        if ($product && $state) {
                                            foreach (($product->meta['options'] ?? []) as $option) {
                                                foreach (($option['values'] ?? []) as $value) {
                                                    if ($value['value'] === $state && $value['has_custom_price']) {
                                                        $set('price', $value['price']);
                                                        return;
                                                    }
                                                }
                                            }
                                            $set('price', $product->price);
                                        }
                                    }),
                                \Filament\Forms\Components\TextInput::make('qty')
                                    ->numeric()
                                    ->default(1)
                                    ->required(),
                                \Filament\Forms\Components\TextInput::make('price')
                                    ->numeric()
                                    ->required(),
                            ])->columns(4)
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        $table = parent::table($table);
        return $table
            ->actions([
                ...$table->getActions(),
                Action::make('retry_fulfillment')
                    ->label('Retry Fulfillment')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->hidden(fn ($record) => $record->status !== 'paid' && $record->status !== 'failed')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        FulfillDigitalOrder::dispatch($record);
                        
                        Notification::make()
                            ->title('Fulfillment Retried')
                            ->body('The fulfillment job has been dispatched again.')
                            ->success()
                            ->send();
                    }),

                Action::make('pay_with_wallet')
                    ->label('Pay with Wallet')
                    ->icon('heroicon-o-wallet')
                    ->color('success')
                    ->hidden(fn ($record) => $record->is_payed || !$record->user_id)
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        try {
                            $user = $record->user;
                            $user->withdraw($record->total, "Payment for Order #{$record->id}");
                            
                            $record->update([
                                'is_payed' => true,
                                'payment_method' => 'wallet',
                                'status' => 'paid'
                            ]);

                            Notification::make()
                                ->title('Paid with Wallet')
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Payment Failed')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),

                Action::make('pay_with_gift_card')
                    ->label('Pay with Gift Card')
                    ->icon('heroicon-o-gift')
                    ->color('info')
                    ->hidden(fn ($record) => $record->is_payed)
                    ->form([
                        TextInput::make('code')
                            ->label('Gift Card Code')
                            ->required()
                    ])
                    ->action(function ($record, array $data) {
                        try {
                            $giftCardService = app(GiftCardService::class);
                            $giftCard = \TomatoPHP\FilamentEcommerce\Models\GiftCard::where('code', $data['code'])->first();
                            
                            if (!$giftCard || !$giftCard->is_activated || $giftCard->balance < $record->total) {
                                throw new \Exception("Invalid gift card or insufficient balance.");
                            }

                            $giftCard->decrement('balance', $record->total);
                            if ($giftCard->balance <= 0) {
                                $giftCard->update(['is_activated' => false]);
                            }

                            $record->update([
                                'is_payed' => true,
                                'payment_method' => 'gift_card',
                                'status' => 'paid'
                            ]);

                            Notification::make()
                                ->title('Paid with Gift Card')
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Payment Failed')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Fulfillment Details')
                    ->schema([
                        RepeatableEntry::make('orderMetas')
                            ->label('Artifacts & Errors')
                            ->schema([
                                TextEntry::make('key')
                                    ->label('Type')
                                    ->formatStateUsing(fn ($state) => str_contains($state, 'artifact') ? 'Success' : 'Error')
                                    ->badge()
                                    ->color(fn ($state) => str_contains($state, 'artifact') ? 'success' : 'danger'),
                                TextEntry::make('value')
                                    ->label('Details')
                                    ->formatStateUsing(function ($state) {
                                        $data = json_decode($state, true);
                                        if (isset($data['error'])) return $data['error'];
                                        if (isset($data['pin_code'])) return "PIN: " . $data['pin_code'];
                                        if (isset($data['card_number'])) return "Card: " . $data['card_number'];
                                        return $state;
                                    }),
                            ])
                            ->columns(2)
                    ])
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
            'view' => Pages\ViewOrder::route('/{record}/show'),
        ];
    }
}
