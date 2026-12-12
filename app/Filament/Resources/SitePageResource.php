<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\SitePage;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class SitePageResource extends BusinessResource
{
    protected static ?string $model = SitePage::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 9;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        $record = $schema->getRecord();
        $group = $record?->key;
        $fields = [];
        foreach (config('site_copy.'.$group, []) as $key => $default) {
            if (str_starts_with($key, 'seo_default_')) {
                continue;
            }
            $fields[] = Textarea::make('copy.'.$key)
                ->label(Str::headline($key))
                ->rows(strlen($default) > 90 ? 3 : 2)
                ->maxLength(2000)
                ->placeholder($default);
        }

        return $schema->components([
            Section::make($group === 'shared' ? 'Shared Website Copy' : 'Public Page Copy')
                ->description('Leave any field blank to use its default. Changes appear on the website when saved.')
                ->schema($fields)->columns(2)->columnSpanFull(),
            Section::make('Search and social')
                ->schema([
                    TextInput::make('seo_title')->label('SEO title')->maxLength(120)->placeholder(config('site_copy.'.$group.'.seo_default_title') ?? 'Use default page title')
                        ->helperText('Aim for a clear, unique title around 50–60 characters.'),
                    Textarea::make('seo_description')->label('Meta description')->maxLength(320)->placeholder(config('site_copy.'.$group.'.seo_default_description') ?? 'Use default page description')
                        ->helperText('Write a short, useful summary around 150–160 characters.'),
                    static::image('social_image')->label('Social sharing image'),
                    Toggle::make('indexable')->label('Allow search indexing')
                        ->helperText('Preview and private pages always remain excluded. For Service Details this applies to all categories.'),
                ])->visible(! in_array($group, ['shared', 'book', 'confirmation'], true))->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->columns([
            TextColumn::make('key')->label('Page or section')
                ->formatStateUsing(fn ($state) => match ($state) {
                    'shared' => 'Shared Website Copy',
                    'categories' => 'Service Categories',
                    'services' => 'Service Details Template',
                    'terms_and_conditions' => 'Terms & Conditions',
                    default => Str::headline($state),
                }),
            TextColumn::make('seo_title')->label('Custom SEO title')->placeholder('Default'),
        ])->defaultSort('id')->paginationPageOptions([25]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageSitePages::route('/')];
    }
}
