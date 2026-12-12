<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\Faq;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FaqResource extends BusinessResource
{
    protected static ?string $model = Faq::class;

    protected static ?int $navigationSort = 7;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $modelLabel = 'FAQ';

    protected static ?string $pluralModelLabel = 'FAQs';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('category_id')->relationship('category', 'name')->searchable()->preload()->placeholder('General question'),
            TextInput::make('question')->maxLength(255)->required(),
            Textarea::make('answer')->columnSpanFull()->maxLength(8000)->required(),
            ...static::publication(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->columns([
            TextColumn::make('question')->sortable()->searchable()->wrap(),
            TextColumn::make('category.name')->sortable()->searchable()->label('Category')->wrap(),
            TextColumn::make('position')->sortable()->wrap(),
            IconColumn::make('active')->boolean()->sortable(),
        ])->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageFaqs::route('/')];
    }
}
