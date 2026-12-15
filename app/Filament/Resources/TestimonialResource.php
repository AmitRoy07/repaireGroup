<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\Testimonial;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TestimonialResource extends BusinessResource
{
    protected static ?string $model = Testimonial::class;

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'Customer Reviews';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->maxLength(255)->required(),
            Textarea::make('review')->columnSpanFull()->maxLength(8000)->required(),
            static::image()->helperText('Optional customer photo.'),
            TextInput::make('rating')->integer()->minValue(1)->maxValue(5),
            ...static::publication(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->columns([
            TextColumn::make('name')->sortable()->searchable()->wrap(),
            TextColumn::make('rating')->sortable()->wrap(),
            TextColumn::make('position')->sortable()->wrap(),
            IconColumn::make('active')->boolean()->sortable(),
        ])->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageTestimonials::route('/')];
    }
}
