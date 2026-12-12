<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\Enquiry;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EnquiryResource extends BusinessResource
{
    protected static ?string $model = Enquiry::class;

    protected static ?int $navigationSort = 2;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-inbox';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('type')->disabled()->dehydrated(false),
            TextInput::make('name')->disabled()->dehydrated(false),
            TextInput::make('mobile')->disabled()->dehydrated(false),
            TextInput::make('email')->disabled()->dehydrated(false),
            TextInput::make('company')->disabled()->dehydrated(false),
            Textarea::make('message')->disabled()->dehydrated(false),
            Select::make('status')->options(['New' => 'New', 'Contacted' => 'Contacted', 'Closed' => 'Closed'])->required(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->columns([
            TextColumn::make('name')->sortable()->searchable()->wrap(),
            TextColumn::make('mobile')->sortable()->searchable()->wrap(),
            TextColumn::make('type')->sortable()->wrap(),
            TextColumn::make('created_at')->sortable()->wrap(),
            TextColumn::make('status')->sortable()->badge()->color(fn (string $state) => match ($state) {
                'New','Pending' => 'warning','Confirmed','Contacted' => 'info','Completed' => 'success',default => 'gray'
            })->wrap(),
        ])->defaultSort('id', 'desc')->filters([SelectFilter::make('status')->options(['New' => 'New', 'Contacted' => 'Contacted', 'Closed' => 'Closed']),
            SelectFilter::make('type')->options(['contact' => 'Contact', 'commercial' => 'Commercial', 'amc' => 'AMC'])]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageEnquiries::route('/')];
    }
}
