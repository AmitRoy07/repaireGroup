<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\Technician;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class TechnicianResource extends BusinessResource
{
    protected static ?string $model = Technician::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(100),
            TextInput::make('phone')->tel()->required()->maxLength(25)
                ->regex('/^\+?[0-9][0-9 ()-]{5,23}[0-9]$/D'),
            TextInput::make('specialization')->label('Appliance specialization')->required()->maxLength(255)
                ->placeholder('AC and refrigerator'),
            Toggle::make('active')->default(true)
                ->helperText('Inactive technicians are unavailable for new assignments. Existing assignments are preserved.'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->columns([
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('phone')->searchable(),
            TextColumn::make('specialization')->searchable()->wrap(),
            IconColumn::make('active')->boolean(),
        ])->defaultSort('name')->filters([TernaryFilter::make('active')]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageTechnicians::route('/')];
    }
}
