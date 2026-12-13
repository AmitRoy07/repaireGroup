<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\ServiceArea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ServiceAreaResource extends BusinessResource
{
    protected static ?string $model = ServiceArea::class;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(120),
            TextInput::make('pin')->required()->regex('/^[1-9][0-9]{5}$/D')->unique(ignoreRecord: true),
            Toggle::make('active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->columns([
            TextColumn::make('name')->searchable(),
            TextColumn::make('pin')->searchable(),
            IconColumn::make('active')->boolean(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageServiceAreas::route('/')];
    }
}
