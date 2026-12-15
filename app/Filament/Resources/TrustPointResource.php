<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\TrustPoint;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TrustPointResource extends BusinessResource
{
    protected static ?string $model = TrustPoint::class;

    protected static ?string $navigationLabel = 'Why Choose Us';

    protected static ?int $navigationSort = 7;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shield-check';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(100),
            Select::make('icon')->options(TrustPoint::ICONS)->default('shield')->required(),
            ...static::publication(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->columns([
            TextColumn::make('title')->searchable()->sortable(),
            TextColumn::make('icon'),
            TextColumn::make('position')->sortable(),
            IconColumn::make('active')->boolean(),
        ])->defaultSort('position');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageTrustPoints::route('/')];
    }
}
