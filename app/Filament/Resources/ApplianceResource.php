<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\Appliance;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ApplianceResource extends BusinessResource
{
    protected static ?string $model = Appliance::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('customer_name')->required()->maxLength(100),
            TextInput::make('mobile')->tel()->required()->regex('/^[0-9]{10}$/D')->maxLength(10)
                ->disabledOn('edit')->dehydrated(fn (string $operation): bool => $operation === 'create')
                ->helperText('Enter the 10-digit number on the customer’s booking. This number identifies the appliance’s booking history.'),
            TextInput::make('name')->label('Appliance name')->required()->maxLength(100),
            TextInput::make('brand')->maxLength(100),
            TextInput::make('model_number')->maxLength(100),
            TextInput::make('serial_number')->maxLength(100),
            Textarea::make('notes')->label('Internal notes')->maxLength(4000)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->columns([
            TextColumn::make('name')->searchable(),
            TextColumn::make('customer_name')->searchable(),
            TextColumn::make('mobile')->searchable(),
            TextColumn::make('model_number')->searchable(),
            TextColumn::make('serial_number')->searchable()->toggleable(),
            TextColumn::make('bookings_count')->counts('bookings')->label('Linked bookings'),
        ])->defaultSort('id', 'desc')->recordActions([
            EditAction::make()->slideOver(),
            Action::make('history')->label('Service history')->visible(fn () => auth()->user()?->hasModulePermission('bookings'))->url(fn (Appliance $record): string => BookingResource::getUrl('index', [
                'filters' => ['appliance' => ['value' => $record->getKey()]],
            ])),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageAppliances::route('/')];
    }
}
