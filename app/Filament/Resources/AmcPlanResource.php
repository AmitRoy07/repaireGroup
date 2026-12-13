<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\AmcPlan;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AmcPlanResource extends BusinessResource
{
    protected static ?string $model = AmcPlan::class;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(120),
            Textarea::make('description')->required()->maxLength(4000),
            TextInput::make('price')->numeric()->minValue(0)->maxValue(99999999.99)->prefix('₹'),
            Toggle::make('active')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->columns([
            TextColumn::make('name')->searchable(),
            TextColumn::make('price')->money('INR'),
            IconColumn::make('active')->boolean(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageAmcPlans::route('/')];
    }
}
