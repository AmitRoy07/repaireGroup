<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\RedirectRule;
use App\Services\SearchTools;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RedirectRuleResource extends BusinessResource
{
    protected static ?string $model = RedirectRule::class;

    protected static ?string $navigationLabel = 'URL redirects';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-arrow-uturn-right';

    protected static ?int $navigationSort = 13;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('source')->label('Old URL path')->placeholder('/old-page')->required()->maxLength(255)
                ->unique(ignoreRecord: true)->helperText('Enter a local path beginning with /. No domain or query string.'),
            TextInput::make('destination')->label('New URL path')->placeholder('/services')->required()->maxLength(255)
                ->rule(function (Get $get, ?RedirectRule $record) {
                    return function (string $attribute, mixed $value, \Closure $fail) use ($get, $record): void {
                        $error = SearchTools::redirectError((string) $get('source'), (string) $value, $record?->id);
                        if ($error) {
                            $fail($error);
                        }
                    };
                }),
            Select::make('status')->label('Redirect type')->options([301 => '301 — Permanent', 302 => '302 — Temporary'])
                ->default(301)->required(),
            Toggle::make('active')->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->columns([
            TextColumn::make('source')->searchable()->sortable(),
            TextColumn::make('destination')->searchable(),
            TextColumn::make('status'),
            IconColumn::make('active')->boolean(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageRedirectRules::route('/')];
    }
}
