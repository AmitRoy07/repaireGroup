<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\Service;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ServiceResource extends BusinessResource
{
    protected static ?string $model = Service::class;

    protected static ?int $navigationSort = 4;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-wrench-screwdriver';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('category_id')->relationship('category', 'name')->searchable()->preload()->required(),
            TextInput::make('name')->maxLength(255)->required(),
            TextInput::make('slug')->maxLength(255)->required()->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->unique(ignoreRecord: true),
            TextInput::make('summary')->maxLength(255)->required()->columnSpanFull(),
            Textarea::make('description')->columnSpanFull()->maxLength(8000),
            static::image(),
            TextInput::make('price')->numeric()->minValue(0)->maxValue(99999999.99)->rules(['decimal:0,2'])->prefix('₹')->required(),
            TextInput::make('offer_price')->numeric()->minValue(0)->maxValue(99999999.99)->rules(['decimal:0,2'])->prefix('₹')->nullable()->lte('price'),
            Toggle::make('starting_from')->inline(false),
            Textarea::make('inclusions')->columnSpanFull()->maxLength(8000),
            Textarea::make('exclusions')->columnSpanFull()->maxLength(8000),
            Textarea::make('warranty')->columnSpanFull()->maxLength(8000),
            ...static::publication(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->columns([
            TextColumn::make('name')->sortable()->searchable()->wrap(),
            TextColumn::make('category.name')->sortable()->searchable()->label('Category')->wrap(),
            TextColumn::make('price')->sortable()->prefix('₹')->wrap(),
            TextColumn::make('offer_price')->sortable()->prefix('₹')->wrap(),
            IconColumn::make('active')->boolean()->sortable(),
        ])->defaultSort('id', 'desc')->filters([SelectFilter::make('category')->relationship('category', 'name')]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageServices::route('/')];
    }
}
