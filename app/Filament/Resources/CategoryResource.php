<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\Category;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CategoryResource extends BusinessResource
{
    protected static ?string $model = Category::class;

    protected static ?int $navigationSort = 3;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->maxLength(255)->required(),
            TextInput::make('slug')->maxLength(255)->required()->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->unique(ignoreRecord: true),
            TextInput::make('summary')->maxLength(255)->required()->columnSpanFull(),
            Textarea::make('description')->columnSpanFull()->maxLength(8000),
            static::image(),
            static::image('banner'),
            TextInput::make('types')->maxLength(255),
            TextInput::make('seo_title')->maxLength(255),
            TextInput::make('seo_description')->maxLength(255),
            static::image('social_image')->label('Social sharing image'),
            Toggle::make('indexable')->label('Allow search indexing')->default(true),
            ...static::publication(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->columns([
            TextColumn::make('name')->sortable()->searchable()->wrap(),
            TextColumn::make('slug')->sortable()->wrap(),
            TextColumn::make('position')->sortable()->wrap(),
            IconColumn::make('active')->boolean()->sortable(),
        ])->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageCategories::route('/')];
    }
}
