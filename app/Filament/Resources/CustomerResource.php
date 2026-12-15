<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\Customer;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CustomerResource extends BusinessResource
{
    protected static ?string $model = Customer::class;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('mobile')->disabled()->dehydrated(false),
            TextInput::make('name')->required()->maxLength(100),
            TextInput::make('email')->email()->maxLength(200),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->columns([
            TextColumn::make('name')->searchable(),
            TextColumn::make('mobile')->searchable(),
            TextColumn::make('bookings_count')->counts('bookings')->sortable(),
        ])->recordActions([
            EditAction::make()->slideOver(),
            Action::make('history')->label('Booking history')->visible(fn () => auth()->user()?->hasModulePermission('bookings'))->url(fn (Customer $record): string => BookingResource::getUrl('index', [
                'filters' => ['customer' => ['value' => $record->id]],
            ])),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageCustomers::route('/')];
    }
}
