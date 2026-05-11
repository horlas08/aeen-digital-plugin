<?php

namespace App\Filament\Resources;

use TomatoPHP\FilamentEcommerce\Filament\Resources\OrderResource as VendorOrderResource;
use Filament\Tables\Table;
use Filament\Forms\Form;
use Filament\Forms;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;
use App\Jobs\FulfillDigitalOrder;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use App\Services\GiftCardService;
use Filament\Forms\Components\TextInput;
use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use TomatoPHP\FilamentTypes\Models\Type;
use TomatoPHP\FilamentInvoices\Models\Invoice;
use TomatoPHP\FilamentPayments\Models\Payment;

class OrderResource extends VendorOrderResource
{
    /**
     * Override the vendor form to remove all physical/shipping fields.
     * We only need: account, status, payment method, items, totals, notes.
     */
    public static function form(Form $form): Form
    {
        $types = Type::query()
            ->where('for', 'orders')
            ->where('type', 'status');

        return $form
            ->schema([
                Forms\Components\TextInput::make('uuid')
                    ->disabled(fn (Order $order) => $order->exists)
                    ->label('Order UUID')
                    ->default(fn () => setting('ordering_stating_code') . '-' . \Illuminate\Support\Str::random(8))
                    ->required()
                    ->columnSpanFull()
                    ->maxLength(255),

                Forms\Components\Grid::make([
                    'sm' => 1,
                    'lg' => 12,
                ])->schema([
                    // ── Order meta ──────────────────────────────────────────
                    Forms\Components\Section::make('Order Details')
                        ->schema([
                            Forms\Components\Select::make('status')
                                ->label('Status')
                                ->searchable()
                                ->preload()
                                ->options((clone $types)->pluck('name', 'key')->toArray())
                                ->required()
                                ->default('pending'),
                            Forms\Components\Select::make('payment_method')
                                ->searchable()
                                ->preload()
                                ->options(
                                    Type::query()
                                        ->where('for', 'orders')
                                        ->where('type', 'payment_methods')
                                        ->pluck('name', 'key')
                                        ->toArray()
                                )
                                ->default('wallet')
                                ->label('Payment Method'),
                            Forms\Components\Toggle::make('is_payed')
                                ->label('Paid'),
                        ])
                        ->columns(3)
                        ->collapsible()
                        ->collapsed(fn ($record) => $record),

                    // ── Customer ─────────────────────────────────────────────
                    Forms\Components\Section::make('Customer')
                        ->schema([
                            Forms\Components\Select::make('account_id')
                                ->searchable()
                                ->options(
                                    \App\Models\Account::query()
                                        ->where('is_active', 1)
                                        ->pluck('name', 'id')
                                        ->toArray()
                                )
                                ->lazy()
                                ->afterStateUpdated(function (Forms\Get $get, Forms\Set $set) {
                                    $account = \App\Models\Account::find($get('account_id'));
                                    if ($account) {
                                        $set('name', $account->name);
                                        $set('phone', $account->phone);
                                    }
                                })
                                ->label('Account')
                                ->required(),
                            Forms\Components\TextInput::make('name')
                                ->label('Name')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('phone')
                                ->label('Phone / Recipient')
                                ->maxLength(255),
                        ])
                        ->columns(3)
                        ->collapsible()
                        ->collapsed(fn ($record) => $record),
                ]),

                // ── Order items ───────────────────────────────────────────────
                Forms\Components\Section::make('Order Items')
                    ->schema([
                        Forms\Components\Repeater::make('items')
                            ->hiddenLabel()
                            ->relationship('ordersItems')
                            ->schema([
                                Forms\Components\Select::make('product_id')
                                    ->label('Product')
                                    ->options(\App\Models\Product::pluck('name', 'id'))
                                    ->required()
                                    ->reactive()
                                    ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('options', [])),
                                Forms\Components\Select::make('options')
                                    ->label('Variant / Option')
                                    ->options(function (Forms\Get $get) {
                                        $product = \App\Models\Product::find($get('product_id'));
                                        if (!$product || !$product->has_options) {
                                            return [];
                                        }
                                        $productOptions = $product->meta['options'] ?? [];
                                        $options = [];
                                        foreach ($productOptions as $option) {
                                            foreach (($option['values'] ?? []) as $value) {
                                                $price = $value['has_custom_price'] ? " ($" . $value['price'] . ")" : '';
                                                $options[$value['value']] = $option['name'] . ': ' . $value['value'] . $price;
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
                                Forms\Components\TextInput::make('qty')
                                    ->numeric()
                                    ->default(1)
                                    ->required(),
                                Forms\Components\TextInput::make('price')
                                    ->numeric()
                                    ->required(),
                            ])
                            ->columns(4),
                    ])
                    ->collapsible()
                    ->collapsed(fn ($record) => $record),

                // ── Totals ────────────────────────────────────────────────────
                Forms\Components\Section::make('Totals')
                    ->schema([
                        Forms\Components\TextInput::make('discount')
                            ->label('Discount')
                            ->numeric()
                            ->default(0),
                        Forms\Components\TextInput::make('vat')
                            ->label('VAT')
                            ->numeric()
                            ->default(0),
                        Forms\Components\TextInput::make('total')
                            ->label('Total')
                            ->numeric()
                            ->default(0),
                        Forms\Components\Textarea::make('notes')
                            ->label('Notes')
                            ->columnSpanFull(),
                    ])
                    ->columns(3)
                    ->collapsible()
                    ->collapsed(fn ($record) => $record),
            ]);
    }

    /**
     * Override the vendor table to hide shipping/physical columns and add
     * digital-service actions.
     */
    public static function table(Table $table): Table
    {
        // Start from the vendor table but strip physical-product columns
        $table = parent::table($table);

        // Hide columns that only make sense for physical orders
        $table->columns(
            collect($table->getColumns())
                ->reject(fn ($col) => in_array($col->getName(), [
                    'address',
                    'shipper.name',
                    'shipping',
                ]))
                ->values()
                ->all()
        );

        return $table
            ->actions([
                ...$table->getActions(),

                // ── Manual fulfillment retry ──────────────────────────────
                Action::make('retry_fulfillment')
                    ->label('Retry Fulfillment')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    // Show for 'paid' (never fulfilled yet) OR 'failed' (previous attempt failed)
                    ->hidden(fn ($record) => !in_array($record->status, ['paid', 'failed']))
                    ->requiresConfirmation()
                    ->modalHeading('Retry Fulfillment')
                    ->modalDescription('This will reset the order status to "paid" and re-dispatch the fulfillment job.')
                    ->action(function ($record) {
                        // Reset to 'paid' so the job eligibility check passes
                        if ($record->status === 'failed') {
                            $record->update(['status' => 'paid']);
                        }

                        FulfillDigitalOrder::dispatch($record->fresh());

                        Notification::make()
                            ->title('Fulfillment Retried')
                            ->body('The fulfillment job has been dispatched.')
                            ->success()
                            ->send();
                    }),

                // ── Pay with wallet ───────────────────────────────────────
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

                            // Create Payment Transaction
                            Payment::create([
                                'model_id' => $user->id,
                                'model_type' => get_class($user),
                                'amount' => $record->total,
                                'final_amount' => $record->total,
                                'status' => 'success',
                                'method_name' => 'Wallet',
                                'method_code' => 'wallet',
                                'method_currency' => 'USD',
                                'trx' => 'WAL-' . strtoupper(\Illuminate\Support\Str::random(12)),
                            ]);

                            // Create/Update Invoice
                            $invoice = Invoice::updateOrCreate(
                                ['model_id' => $record->id, 'model_type' => get_class($record)],
                                [
                                    'account_id' => $record->account_id,
                                    'uuid' => 'INV-' . $record->uuid,
                                    'total' => $record->total,
                                    'vat' => $record->vat,
                                    'discount' => $record->discount,
                                    'status' => 'paid',
                                    'is_payed' => true,
                                    'payment_method' => 'wallet',
                                ]
                            );

                            $record->update([
                                'is_payed'       => true,
                                'payment_method' => 'wallet',
                                'status'         => 'paid',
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

                // ── Pay with gift card ────────────────────────────────────
                Action::make('pay_with_gift_card')
                    ->label('Pay with Gift Card')
                    ->icon('heroicon-o-gift')
                    ->color('info')
                    ->hidden(fn ($record) => $record->is_payed)
                    ->form([
                        TextInput::make('code')
                            ->label('Gift Card Code')
                            ->required(),
                    ])
                    ->action(function ($record, array $data) {
                        try {
                            $giftCard = \TomatoPHP\FilamentEcommerce\Models\GiftCard::where('code', $data['code'])->first();

                            if (!$giftCard || !$giftCard->is_activated || $giftCard->balance < $record->total) {
                                throw new \Exception('Invalid gift card or insufficient balance.');
                            }

                            $giftCard->decrement('balance', $record->total);
                            if ($giftCard->balance <= 0) {
                                $giftCard->update(['is_activated' => false]);
                            }

                            // Create Payment Transaction
                            Payment::create([
                                'model_id' => $record->user_id ?: $record->account_id,
                                'model_type' => $record->user_id ? \App\Models\User::class : \App\Models\Account::class,
                                'amount' => $record->total,
                                'final_amount' => $record->total,
                                'status' => 'success',
                                'method_name' => 'Gift Card',
                                'method_code' => 'gift_card',
                                'method_currency' => 'USD',
                                'trx' => 'GFT-' . strtoupper(\Illuminate\Support\Str::random(12)),
                            ]);

                            // Create/Update Invoice
                            $invoice = Invoice::updateOrCreate(
                                ['model_id' => $record->id, 'model_type' => get_class($record)],
                                [
                                    'account_id' => $record->account_id,
                                    'uuid' => 'INV-' . $record->uuid,
                                    'total' => $record->total,
                                    'vat' => $record->vat,
                                    'discount' => $record->discount,
                                    'status' => 'paid',
                                    'is_payed' => true,
                                    'payment_method' => 'gift_card',
                                ]
                            );

                            $record->update([
                                'is_payed'       => true,
                                'payment_method' => 'gift_card',
                                'status'         => 'paid',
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

    /**
     * Custom infolist focused on digital fulfillment artifacts and errors.
     * No shipping or physical delivery sections.
     */
    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                // ── Order summary ─────────────────────────────────────────
                Section::make('Order Summary')
                    ->schema([
                        TextEntry::make('uuid')->label('UUID'),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn ($state) => match ($state) {
                                'completed' => 'success',
                                'failed'    => 'danger',
                                'paid'      => 'info',
                                default     => 'warning',
                            }),
                        TextEntry::make('total')
                            ->label('Total')
                            ->money('USD'),
                        TextEntry::make('payment_method')->label('Payment Method'),
                        TextEntry::make('is_payed')
                            ->label('Paid')
                            ->badge()
                            ->formatStateUsing(fn ($state) => $state ? 'Yes' : 'No')
                            ->color(fn ($state) => $state ? 'success' : 'danger'),
                        TextEntry::make('created_at')->label('Placed At')->dateTime(),
                    ])
                    ->columns(3),

                // ── Customer ──────────────────────────────────────────────
                Section::make('Customer')
                    ->schema([
                        TextEntry::make('account.name')->label('Name'),
                        TextEntry::make('phone')->label('Phone / Recipient'),
                        TextEntry::make('user.email')->label('Email'),
                    ])
                    ->columns(3),

                // ── Fulfillment artifacts & errors ────────────────────────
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
                                        if (!is_array($data)) {
                                            return $state;
                                        }
                                        if (isset($data['error'])) {
                                            return '❌ ' . $data['error'];
                                        }
                                        $parts = [];
                                        if (!empty($data['product_name'])) {
                                            $parts[] = $data['product_name'];
                                        }
                                        if (!empty($data['pin_code'])) {
                                            $parts[] = 'PIN: ' . $data['pin_code'];
                                        }
                                        if (!empty($data['card_number'])) {
                                            $parts[] = 'Card: ' . $data['card_number'];
                                        }
                                        if (!empty($data['qr_code_url'])) {
                                            $parts[] = 'QR: ' . $data['qr_code_url'];
                                        }
                                        if (!empty($data['transaction_id'])) {
                                            $parts[] = 'TxID: ' . $data['transaction_id'];
                                        }
                                        if (!empty($data['recipient'])) {
                                            $parts[] = '→ ' . $data['recipient'];
                                        }
                                        return implode(' | ', $parts) ?: $state;
                                    })
                                    ->copyable(),
                            ])
                            ->columns(2),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit'   => Pages\EditOrder::route('/{record}/edit'),
            'view'   => Pages\ViewOrder::route('/{record}/show'),
        ];
    }
}
