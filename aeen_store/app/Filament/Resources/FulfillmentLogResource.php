<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FulfillmentLogResource\Pages;
use TomatoPHP\FilamentEcommerce\Models\OrderMeta;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FulfillmentLogResource extends Resource
{
    protected static ?string $model = OrderMeta::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-magnifying-glass';

    protected static ?string $navigationGroup = 'Shop';

    protected static ?string $navigationLabel = 'Fulfillment Logs';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('key', 'like', 'fulfillment_artifact_%')
            ->orWhere('key', 'like', 'fulfillment_error_%');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('key')
                    ->disabled(),
                Forms\Components\Select::make('order_id')
                    ->relationship('order', 'id')
                    ->disabled(),
                Forms\Components\KeyValue::make('value')
                    ->label('Artifact Data')
                    ->formatStateUsing(fn ($state) => json_decode($state, true))
                    ->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('order.id')
                    ->label('Order #')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('key')
                    ->label('Type')
                    ->formatStateUsing(fn ($state) => str_contains($state, 'artifact') ? 'Success' : 'Error')
                    ->badge()
                    ->color(fn ($state) => str_contains($state, 'artifact') ? 'success' : 'danger'),
                Tables\Columns\TextColumn::make('value')
                    ->label('Details')
                    ->formatStateUsing(function ($state) {
                        $data = json_decode($state, true);
                        if (isset($data['domain'])) {
                            return ucfirst($data['domain']) . ": " . ($data['recipient'] ?? 'N/A');
                        }
                        return $data['error'] ?? 'N/A';
                    })
                    ->limit(50),
                Tables\Columns\TextColumn::make('value_json')
                    ->label('PIN/Code')
                    ->state(function (OrderMeta $record) {
                        $data = json_decode($record->value, true);
                        return $data['pin_code'] ?? $data['card_number'] ?? null;
                    })
                    ->copyable()
                    ->placeholder('N/A'),
            ])
            ->filters([
                Tables\Filters\Filter::make('success')
                    ->query(fn (Builder $query) => $query->where('key', 'like', 'fulfillment_artifact_%')),
                Tables\Filters\Filter::make('errors')
                    ->query(fn (Builder $query) => $query->where('key', 'like', 'fulfillment_error_%')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFulfillmentLogs::route('/'),
        ];
    }
}
