<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\Banner;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BannerResource extends BusinessResource
{
    public static function canViewAny(): bool
    {
        return false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    protected static ?string $model = Banner::class;

    protected static ?int $navigationSort = 5;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->maxLength(255)->required(),
            Textarea::make('description')->columnSpanFull()->maxLength(8000)->required(),
            static::image(),
            TextInput::make('cta_label')->maxLength(255),
            TextInput::make('cta_link')->maxLength(255)->regex('~^/(?!/)[a-zA-Z0-9/#_-]*$~D')->helperText('Internal path such as /services/ac'),
            ...static::publication(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->columns([
            TextColumn::make('title')->sortable()->searchable()->wrap(),
            TextColumn::make('cta_label')->sortable()->wrap(),
            TextColumn::make('position')->sortable()->wrap(),
            IconColumn::make('active')->boolean()->sortable(),
        ])->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageBanners::route('/')];
    }
}
