<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DigitalProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Resources\Concerns\Translatable;
use Filament\Tables;
use Filament\Tables\Table;
use TomatoPHP\FilamentCms\Models\Category;
use Illuminate\Support\Str;

/**
 * Digital Products Resource
 *
 * Covers TWO kinds of products:
 *
 *  1. API-synced products  — fetched from external providers (esimaccess, reloadly, etc.)
 *                            via "Sync Catalog". These have `meta.available_providers` set.
 *
 *  2. Manual products      — created by admins (ebooks, internal gift cards, etc.)
 *                            These are created here and fulfilled internally.
 *
 * Digital Services (the API drivers) are managed separately under
 * Settings → Digital Services.
 */
class DigitalProductResource extends Resource
{
    use Translatable;

    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $navigationGroup = 'Shop';

    protected static ?int $navigationSort = 2;

    public static function getPluralLabel(): ?string
    {
        return 'Digital Products';
    }

    public static function getLabel(): ?string
    {
        return 'Digital Product';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Tabs')
                    ->tabs([

                        // ── 1. Basic Info ─────────────────────────────────────
                        Forms\Components\Tabs\Tab::make('Basic Info')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                Forms\Components\Hidden::make('type')->default('digital'),

                                Forms\Components\TextInput::make('name')
                                    ->label('Product Name')
                                    ->lazy()
                                    ->afterStateUpdated(fn (Forms\Get $get, Forms\Set $set) =>
                                        $set('slug', Str::slug($get('name')))
                                    )
                                    ->required()
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('slug')
                                    ->required()
                                    ->maxLength(255),

                                Forms\Components\TextInput::make('sku')
                                    ->label('SKU')
                                    ->default(fn () => 'DIG-' . strtoupper(Str::random(8)))
                                    ->unique(Product::class, 'sku', ignoreRecord: true),

                                Forms\Components\TextInput::make('price')
                                    ->label('Price (USD)')
                                    ->required()
                                    ->numeric()
                                    ->prefix('$'),

                                Forms\Components\TextInput::make('discount')
                                    ->label('Discount Amount (USD)')
                                    ->numeric()
                                    ->prefix('$')
                                    ->default(0),

                                Forms\Components\Textarea::make('about')
                                    ->label('Short Description')
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Forms\Components\Toggle::make('is_activated')
                                    ->label('Active (visible in store)')
                                    ->default(true)
                                    ->columnSpanFull(),
                            ])->columns(2),

                        // ── 2. Category & Media ───────────────────────────────
                        Forms\Components\Tabs\Tab::make('Category & Media')
                            ->icon('heroicon-o-tag')
                            ->schema([
                                Forms\Components\Select::make('category_id')
                                    ->label('Category')
                                    ->searchable()
                                    ->preload()
                                    ->options(
                                        Category::query()
                                            ->where('for', 'product')
                                            ->where('type', 'category')
                                            ->pluck('name', 'id')
                                            ->toArray()
                                    )
                                    ->helperText('Manage categories via CMS → Categories in the sidebar.')
                                    ->columnSpanFull(),

                                Forms\Components\SpatieMediaLibraryFileUpload::make('feature_image')
                                    ->label('Product Image')
                                    ->collection('feature_image')
                                    ->image()
                                    ->columnSpanFull(),

                                Forms\Components\RichEditor::make('description')
                                    ->label('Full Description')
                                    ->columnSpanFull(),

                                Forms\Components\RichEditor::make('details')
                                    ->label('Additional Details')
                                    ->columnSpanFull(),
                            ])->columns(1),

                        // ── 3. Fulfillment Type ───────────────────────────────
                        // Only relevant for manually-created products.
                        // API-synced products have this set automatically by the sync command.
                        Forms\Components\Tabs\Tab::make('Fulfillment')
                            ->icon('heroicon-o-bolt')
                            ->schema([
                                Forms\Components\Placeholder::make('fulfillment_help')
                                    ->label('')
                                    ->content(function (?Product $record): string {
                                        if (!$record) {
                                            return 'Set the fulfillment type for this product. '
                                                . 'For products synced from API providers, this is set automatically — '
                                                . 'you do not need to change it.';
                                        }

                                        $providers = $record->meta['available_providers'] ?? [];
                                        if (!empty($providers)) {
                                            $list = collect($providers)
                                                ->map(fn ($p) => is_array($p)
                                                    ? ucfirst($p['driver'] ?? '?') . ' ($' . number_format((float)($p['price'] ?? 0), 2) . ')'
                                                    : ucfirst((string) $p)
                                                )
                                                ->implode(', ');
                                            return "This product is fulfilled via API providers: {$list}";
                                        }

                                        return 'This is a manually-managed product. Set the fulfillment domain below.';
                                    })
                                    ->columnSpanFull(),

                                Forms\Components\Select::make('meta->domain')
                                    ->label('Fulfillment Domain')
                                    ->options([
                                        'aeen_giftcard' => 'Aeen Internal Gift Card (generates a redeemable code)',
                                        'giftcards'     => 'Third-Party Gift Card (via API provider)',
                                        'airtime'       => 'Airtime / Mobile Top-Up (via API provider)',
                                        'esim'          => 'eSIM Plan (via API provider)',
                                        'utility'       => 'Utility Bill Payment (via API provider)',
                                        'download'      => 'Downloadable File (ebook, template, etc.)',
                                    ])
                                    ->helperText(
                                        'For API-synced products this is set automatically. '
                                        . 'For manual products, choose "Aeen Internal Gift Card" or "Downloadable File".'
                                    )
                                    ->columnSpanFull(),
                            ])->columns(1),

                        // ── 4. Variants & Pricing ─────────────────────────────
                        Forms\Components\Tabs\Tab::make('Variants & Pricing')
                            ->icon('heroicon-o-swatch')
                            ->schema([
                                Forms\Components\Toggle::make('has_options')
                                    ->label('This product has variants (e.g. $10 / $25 / $50 denominations)')
                                    ->live()
                                    ->columnSpanFull(),

                                Forms\Components\Repeater::make('meta->options')
                                    ->hidden(fn (Forms\Get $get) => !$get('has_options'))
                                    ->label('Variants')
                                    ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                                    ->collapsed()
                                    ->collapsible()
                                    ->cloneable()
                                    ->schema([
                                        Forms\Components\TextInput::make('name')
                                            ->label('Variant Name (e.g. "$10 Card")')
                                            ->required(),
                                        Forms\Components\Repeater::make('values')
                                            ->itemLabel(fn (array $state): ?string => $state['value'] ?? null)
                                            ->collapsed()
                                            ->collapsible()
                                            ->cloneable()
                                            ->label('Values')
                                            ->schema([
                                                Forms\Components\TextInput::make('value')
                                                    ->required()
                                                    ->columnSpanFull(),
                                                Forms\Components\Toggle::make('has_custom_price')
                                                    ->label('Custom price for this value')
                                                    ->columnSpanFull()
                                                    ->live(),
                                                Forms\Components\TextInput::make('price')
                                                    ->hidden(fn (Forms\Get $get) => !$get('has_custom_price'))
                                                    ->numeric()
                                                    ->prefix('$'),
                                                Forms\Components\TextInput::make('discount')
                                                    ->hidden(fn (Forms\Get $get) => !$get('has_custom_price'))
                                                    ->numeric()
                                                    ->prefix('$'),
                                            ])->columns(2),
                                    ])->columnSpanFull(),

                                Forms\Components\Section::make('Stock')
                                    ->schema([
                                        Forms\Components\Toggle::make('is_in_stock')
                                            ->label('In Stock')
                                            ->default(true),
                                        Forms\Components\Toggle::make('has_unlimited_stock')
                                            ->label('Unlimited Stock')
                                            ->default(true),
                                    ])->columns(2),
                            ]),

                        // ── 5. Company & Region ──────────────────────────────
                        // Used for multi-store setups. Each company is a separate
                        // store/region. Products can be scoped to a company and branch
                        // for inventory, reporting, and order routing.
                        // For a single store, just pick your one company and branch.
                        Forms\Components\Tabs\Tab::make('Store / Region')
                            ->icon('heroicon-o-building-storefront')
                            ->schema([
                                Forms\Components\Placeholder::make('store_help')
                                    ->label('')
                                    ->content(
                                        'Assign this product to a store/company and branch. '
                                        . 'In a multi-store setup each company is a separate storefront. '
                                        . 'For a single store, select your default company and branch.'
                                    )
                                    ->columnSpanFull(),

                                Forms\Components\Select::make('company_id')
                                    ->label('Company / Store')
                                    ->options(\TomatoPHP\FilamentEcommerce\Models\Company::pluck('name', 'id'))
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->default(fn () => \TomatoPHP\FilamentEcommerce\Models\Company::first()?->id),

                                Forms\Components\Select::make('branch_id')
                                    ->label('Branch')
                                    ->options(fn (Forms\Get $get) =>
                                        \TomatoPHP\FilamentEcommerce\Models\Branch::where('company_id', $get('company_id'))
                                            ->pluck('name', 'id')
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->default(fn () => \TomatoPHP\FilamentEcommerce\Models\Branch::first()?->id),
                            ])->columns(2),

                        // ── 6. Media Gallery ──────────────────────────────────
                        Forms\Components\Tabs\Tab::make('Gallery')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                Forms\Components\SpatieMediaLibraryFileUpload::make('gallery')
                                    ->collection('gallery')
                                    ->multiple()
                                    ->reorderable()
                                    ->image()
                                    ->columnSpanFull(),
                            ]),

                    ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\SpatieMediaLibraryImageColumn::make('feature_image')
                    ->square()
                    ->collection('feature_image'),

                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('price')
                    ->money('USD')
                    ->sortable(),

                Tables\Columns\TextColumn::make('meta->domain')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'airtime'       => 'Airtime',
                        'giftcards'     => 'Gift Card (API)',
                        'esim'          => 'eSIM',
                        'utility'       => 'Utility',
                        'aeen_giftcard' => 'Aeen Gift Card',
                        'download'      => 'Download',
                        default         => $state ?? 'Unknown',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'airtime'       => 'info',
                        'giftcards'     => 'success',
                        'esim'          => 'warning',
                        'utility'       => 'danger',
                        'aeen_giftcard' => 'primary',
                        'download'      => 'gray',
                        default         => 'gray',
                    }),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->sortable(),

                Tables\Columns\IconColumn::make('meta->available_providers')
                    ->label('API Synced')
                    ->boolean()
                    ->trueIcon('heroicon-o-cloud-arrow-down')
                    ->falseIcon('heroicon-o-pencil-square')
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->state(fn (Product $record): bool => !empty($record->meta['available_providers'] ?? []))
                    ->tooltip(fn (Product $record): string => !empty($record->meta['available_providers'] ?? [])
                        ? 'Synced from API provider'
                        : 'Manually created'
                    ),

                Tables\Columns\ToggleColumn::make('is_activated')
                    ->label('Active'),
            ])
            ->groups([
                Tables\Grouping\Group::make('meta->domain')
                    ->label('Type')
                    ->collapsible(),
                Tables\Grouping\Group::make('category.name')
                    ->label('Category')
                    ->collapsible(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Category')
                    ->options(
                        Category::query()
                            ->where('for', 'product')
                            ->where('type', 'category')
                            ->pluck('name', 'id')
                            ->toArray()
                    ),
                Tables\Filters\TernaryFilter::make('is_activated')
                    ->label('Active'),
            ])
            ->headerActions([
                // Sync all API products
                Tables\Actions\Action::make('sync_all')
                    ->label('Sync All API Products')
                    ->icon('heroicon-o-arrow-path')
                    ->color('info')
                    ->requiresConfirmation()
                    ->modalHeading('Sync All API Products')
                    ->modalDescription(
                        'This will fetch products from all active API providers (esimaccess, reloadly, etc.) '
                        . 'and update existing products or create new ones. '
                        . 'Manually-created products are not affected.'
                    )
                    ->action(function () {
                        \Illuminate\Support\Facades\Artisan::call('store:sync-catalog');
                        \Filament\Notifications\Notification::make()
                            ->title('API Catalog Synced')
                            ->body(\Illuminate\Support\Facades\Artisan::output() ?: 'Done.')
                            ->success()
                            ->send();
                    }),
            ])
            ->actions([
                Tables\Actions\ReplicateAction::make()
                    ->beforeReplicaSaved(function (Product $replica) {
                        $replica->sku = 'DIG-' . strtoupper(Str::random(8));
                        $replica->slug = $replica->slug . '-copy';
                    }),
                Tables\Actions\Action::make('generate_codes')
                    ->label('Generate Codes')
                    ->icon('heroicon-o-key')
                    ->color('warning')
                    ->form([
                        Forms\Components\TextInput::make('quantity')
                            ->label('Quantity')
                            ->numeric()
                            ->default(10)
                            ->required(),
                        Forms\Components\Select::make('type')
                            ->label('Code Type')
                            ->options([
                                'alphanumeric' => 'Alphanumeric (A1B2)',
                                'numeric'      => 'Numeric (1234)',
                                'alphabetic'   => 'Alphabetic (ABCD)',
                            ])
                            ->default('alphanumeric'),
                        Forms\Components\TextInput::make('prefix')
                            ->label('Prefix'),
                    ])
                    ->action(function (Product $record, array $data) {
                        $record->generateCodes($data['quantity'], [
                            'type' => $data['type'],
                            'prefix' => $data['prefix'],
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->title('Codes Generated')
                            ->body("Successfully generated {$data['quantity']} codes.")
                            ->success()
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('activate')
                        ->label('Activate Selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn (\Illuminate\Database\Eloquent\Collection $records) =>
                            $records->each->update(['is_activated' => true])
                        )
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('deactivate')
                        ->label('Deactivate Selected')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->action(fn (\Illuminate\Database\Eloquent\Collection $records) =>
                            $records->each->update(['is_activated' => false])
                        )
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            \TomatoPHP\FilamentEcommerce\Filament\Resources\ProductResource\RelationManagers\ProductReviewManager::make(),
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListDigitalProducts::route('/'),
            'create' => Pages\CreateDigitalProduct::route('/create'),
            'edit'   => Pages\EditDigitalProduct::route('/{record}/edit'),
        ];
    }
}
