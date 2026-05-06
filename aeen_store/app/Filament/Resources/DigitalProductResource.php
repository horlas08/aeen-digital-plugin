<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DigitalProductResource\Pages;
use App\Models\Product;
use TomatoPHP\FilamentEcommerce\Models\Company;
use TomatoPHP\FilamentEcommerce\Models\Branch;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use TomatoPHP\FilamentCms\Models\Category;
use Illuminate\Support\Str;

use Filament\Resources\Concerns\Translatable;

class DigitalProductResource extends Resource
{
    use Translatable;

    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cloud';

    protected static ?string $navigationGroup = 'Shop';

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
                        Forms\Components\Tabs\Tab::make('Details')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                Forms\Components\Hidden::make('type')->default('digital'),
                                Forms\Components\TextInput::make('name')
                                    ->lazy()
                                    ->afterStateUpdated(fn (Forms\Get $get, Forms\Set $set) => $set('slug', Str::slug($get('name'))))
                                    ->required(),
                                Forms\Components\TextInput::make('slug')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\Textarea::make('about')->columnSpanFull(),
                                Forms\Components\TextInput::make('sku')
                                    ->default(uniqid())
                                    ->unique(Product::class, 'sku', ignoreRecord: true),
                                Forms\Components\TextInput::make('price')
                                    ->required()
                                    ->numeric()
                                    ->prefix('$'),
                                Forms\Components\TextInput::make('discount')
                                    ->numeric()
                                    ->live()
                                    ->prefix('%')
                                    ->default(0),
                                Forms\Components\Toggle::make('is_activated')->columnSpanFull()->default(true),
                            ])->columns(2),
                        
                        Forms\Components\Tabs\Tab::make('Digital Service')
                            ->icon('heroicon-o-cpu-chip')
                            ->schema([
                                Forms\Components\Placeholder::make('provider_info')
                                    ->label('Provider Availability')
                                    ->content(function (Product $record) {
                                        return collect($record->meta['available_providers'] ?? [])
                                            ->map(function ($provider) {
                                                if (is_array($provider)) {
                                                    $name = ucfirst($provider['driver'] ?? 'Provider');
                                                    $price = isset($provider['price']) ? ' - $' . number_format((float) $provider['price'], 2) : '';

                                                    return "{$name}{$price}";
                                                }

                                                return ucfirst((string) $provider);
                                            })
                                            ->implode("\n");
                                    }),
                                
                                Forms\Components\TextInput::make('meta->domain')
                                    ->label('Domain (e.g. airtime, giftcards)')
                                    ->disabled(),
                                
                                Forms\Components\KeyValue::make('meta')
                                    ->label('All Metadata')
                                    ->disabled()
                                    ->dehydrated(false),
                            ])->columns(1),

                        Forms\Components\Tabs\Tab::make('Categorization')
                            ->icon('heroicon-o-tag')
                            ->schema([
                                Forms\Components\SpatieMediaLibraryFileUpload::make('feature_image')
                                    ->columnSpanFull()
                                    ->collection('feature_image'),
                                Forms\Components\Select::make('category_id')
                                    ->columnSpanFull()
                                    ->searchable()
                                    ->preload()
                                    ->options(Category::query()
                                        ->where('for', 'product')
                                        ->where('type', 'category')
                                        ->pluck('name', 'id')
                                        ->toArray()
                                    ),
                                Forms\Components\RichEditor::make('description')->columnSpanFull(),
                                Forms\Components\RichEditor::make('details')->columnSpanFull(),
                            ])->columns(2),

                        Forms\Components\Tabs\Tab::make('Company & Region')
                            ->icon('heroicon-o-building-office')
                            ->schema([
                                Forms\Components\Select::make('company_id')
                                    ->label('Company / Region')
                                    ->options(Company::pluck('name', 'id'))
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->required(),
                                Forms\Components\Select::make('branch_id')
                                    ->label('Branch / physical location')
                                    ->options(fn (Forms\Get $get) => Branch::where('company_id', $get('company_id'))->pluck('name', 'id'))
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                            ])->columns(2),

                        Forms\Components\Tabs\Tab::make('Digital Delivery')
                            ->icon('heroicon-o-bolt')
                            ->schema([
                                Forms\Components\Select::make('domain')
                                    ->label('Service Domain')
                                    ->dehydrated(false)
                                    ->afterStateHydrated(fn (Forms\Components\Select $component, ?Product $record) => $component->state($record?->meta['domain'] ?? null))
                                    ->options([
                                        'airtime' => 'Airtime',
                                        'data' => 'Data Bundle',
                                        'utility' => 'Utility (Electricity/Water)',
                                        'giftcards' => 'Gift Cards',
                                        'aeen_giftcard' => 'Aeen Gift Card (Internal)',
                                    ])
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('meta->domain', $state)),
                                
                                Forms\Components\Select::make('available_providers')
                                    ->label('Available Providers')
                                    ->multiple()
                                    ->dehydrated(false)
                                    ->afterStateHydrated(function (Forms\Components\Select $component, ?Product $record) {
                                        $providers = collect($record?->meta['available_providers'] ?? [])
                                            ->map(fn ($provider) => is_array($provider) ? ($provider['driver'] ?? null) : $provider)
                                            ->filter()
                                            ->values()
                                            ->all();

                                        $component->state($providers);
                                    })
                                    ->options([
                                        'mtn' => 'MTN',
                                        'glo' => 'Glo',
                                        'airtel' => 'Airtel',
                                        '9mobile' => '9mobile',
                                        'smile' => 'Smile',
                                        'spectranet' => 'Spectranet',
                                    ])
                                    ->live()
                                    ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('meta->available_providers', $state)),

                                Forms\Components\KeyValue::make('meta')
                                    ->label('Additional Configuration')
                            ])->columns(2),
                        Forms\Components\Tabs\Tab::make('Inventory & Variants')
                            ->icon('heroicon-o-swatch')
                            ->schema([
                                Forms\Components\Toggle::make('has_options')
                                    ->label('Has Variants / Options')
                                    ->live(),
                                Forms\Components\TextInput::make('min_stock_alert')
                                    ->label('Min Stock Alert')
                                    ->numeric()
                                    ->default(0),
                                Forms\Components\TextInput::make('max_stock_alert')
                                    ->label('Max Stock Alert')
                                    ->numeric()
                                    ->default(0),
                                Forms\Components\Repeater::make('meta->options')
                                    ->hidden(fn (Forms\Get $get) => !$get('has_options'))
                                    ->label('Options')
                                    ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                                    ->collapsed()
                                    ->collapsible()
                                    ->cloneable()
                                    ->schema([
                                        Forms\Components\TextInput::make('name')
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
                                                    ->label('Custom Price for this value')
                                                    ->columnSpanFull()
                                                    ->live(),
                                                Forms\Components\TextInput::make('price')
                                                    ->hidden(fn (Forms\Get $get) => !$get('has_custom_price'))
                                                    ->numeric()
                                                    ->prefix('$'),
                                                Forms\Components\TextInput::make('discount')
                                                    ->hidden(fn (Forms\Get $get) => !$get('has_custom_price'))
                                                    ->numeric()
                                                    ->prefix('%'),
                                            ])->columns(2),
                                    ])->columnSpanFull(),
                                
                                Forms\Components\Section::make('Stock Control')
                                    ->schema([
                                        Forms\Components\Toggle::make('is_in_stock')->default(true),
                                        Forms\Components\Toggle::make('has_unlimited_stock')->default(true),
                                    ])->columns(2),
                            ]),

                        Forms\Components\Tabs\Tab::make('Media Gallery')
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
            ->headerActions([
                Tables\Actions\ExportAction::make()
                    ->exporter(\TomatoPHP\FilamentEcommerce\Filament\Export\ExportProducts::class),
                Tables\Actions\ImportAction::make()
                    ->importer(\TomatoPHP\FilamentEcommerce\Filament\Import\ImportProducts::class),
            ])
            ->columns([
                Tables\Columns\SpatieMediaLibraryImageColumn::make('feature_image')->square()->collection('feature_image'),
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('price')->money('USD')->sortable(),
                Tables\Columns\TextColumn::make('meta->domain')
                    ->label('Domain')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'airtime' => 'info',
                        'giftcards' => 'success',
                        'esim' => 'warning',
                        'utility' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\ToggleColumn::make('is_activated'),
                Tables\Columns\TextColumn::make('category.name'),
            ])
            ->groups([
                Tables\Grouping\Group::make('type')
                    ->label('Product Type')
                    ->collapsible(),
                Tables\Grouping\Group::make('meta->domain')
                    ->label('Domain')
                    ->collapsible(),
                Tables\Grouping\Group::make('category.name')
                    ->label('Category')
                    ->collapsible(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('company_id')
                    ->label('Company / Region')
                    ->options(Company::pluck('name', 'id'))
                    ->searchable(),
                Tables\Filters\SelectFilter::make('branch_id')
                    ->label('Branch')
                    ->options(Branch::pluck('name', 'id'))
                    ->searchable(),
                Tables\Filters\SelectFilter::make('category_id')
                    ->options(Category::query()->where('for', 'product')->where('type', 'category')->pluck('name', 'id')->toArray())
            ])
            ->actions([
                Tables\Actions\ReplicateAction::make()
                    ->beforeReplicaSaved(function (Product $replica) {
                        $replica->sku = $replica->sku . '-copy-' . rand(1, 100);
                    }),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('activate')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn (\Illuminate\Database\Eloquent\Collection $records) => $records->each->update(['is_activated' => true]))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('deactivate')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->action(fn (\Illuminate\Database\Eloquent\Collection $records) => $records->each->update(['is_activated' => false]))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            \TomatoPHP\FilamentEcommerce\Filament\Resources\ProductResource\RelationManagers\ProductReviewManager::make(),
            \TomatoPHP\FilamentEcommerce\Filament\Resources\ProductResource\RelationManagers\CodesManager::make(),
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDigitalProducts::route('/'),
            'create' => Pages\CreateDigitalProduct::route('/create'),
            'edit' => Pages\EditDigitalProduct::route('/{record}/edit'),
            'dashboard' => Pages\ProviderDashboard::route('/dashboard'),
        ];
    }
}
