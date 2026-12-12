<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\Booking;
use App\Models\Category;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BookingResource extends BusinessResource
{
    protected static ?string $model = Booking::class;

    protected static ?int $navigationSort = 1;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('reference')->disabled()->dehydrated(false),
            TextInput::make('service_name')->disabled()->dehydrated(false),
            TextInput::make('price')->disabled()->dehydrated(false),
            TextInput::make('date')->disabled()->dehydrated(false),
            TextInput::make('slot')->disabled()->dehydrated(false),
            TextInput::make('name')->disabled()->dehydrated(false),
            TextInput::make('mobile')->disabled()->dehydrated(false),
            TextInput::make('email')->disabled()->dehydrated(false),
            Textarea::make('address')->disabled()->dehydrated(false),
            Textarea::make('instructions')->disabled()->dehydrated(false),
            Toggle::make('starting_from')->disabled()->dehydrated(false),
            Select::make('status')->options(['Pending' => 'Pending', 'Confirmed' => 'Confirmed', 'Completed' => 'Completed', 'Cancelled' => 'Cancelled'])->required(),
            Textarea::make('notes')->columnSpanFull()->maxLength(8000),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->columns([
            TextColumn::make('reference')->sortable()->searchable()->wrap(),
            TextColumn::make('mobile')->sortable()->searchable()->wrap(),
            TextColumn::make('service_name')->sortable()->searchable()->wrap(),
            TextColumn::make('date')->sortable()->wrap(),
            TextColumn::make('status')->sortable()->badge()->color(fn (string $state) => match ($state) {
                'New','Pending' => 'warning','Confirmed','Contacted' => 'info','Completed' => 'success',default => 'gray'
            })->wrap(),
        ])->defaultSort('id', 'desc')->filters([SelectFilter::make('status')->options(['Pending' => 'Pending', 'Confirmed' => 'Confirmed', 'Completed' => 'Completed', 'Cancelled' => 'Cancelled']),
            SelectFilter::make('category')->options(fn () => Category::pluck('name', 'id'))->query(fn ($query, $data) => $query->when($data['value'] ?? null, fn ($q, $id) => $q->whereHas('service', fn ($s) => $s->where('category_id', $id)))),
            Filter::make('appointment')->schema([DatePicker::make('date')->label('Visit date')])->query(fn ($query, $data) => $query->when($data['date'] ?? null, fn ($q, $date) => $q->whereDate('date', $date)))]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageBookings::route('/')];
    }
}
