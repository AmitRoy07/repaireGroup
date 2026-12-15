<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\SitePage;
use App\Services\SiteContent;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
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

    public static function form(Schema $schema): Schema
    {
        $record = $schema->getRecord();
        $group = $record?->key;
        $customPage = $record === null || str_starts_with($group ?? '', 'page:');
        $emailTemplate = in_array($group, ['owner_email', 'customer_email'], true);
        $legalPage = in_array($group, ['privacy_policy', 'terms_and_conditions'], true);
        $layout = config('site_layouts.'.$group, []);
        $layoutGroups = config('site_layout_groups.'.$group, []);
        $fields = [];
        foreach (config('site_copy.'.$group, []) as $key => $default) {
            if ($group === 'home' && in_array($key, [
                'hero_title', 'hero_second_line', 'hero_highlight', 'banner_default_action', 'find_a_service',
                'hero_heading', 'hero_description', 'hero_button_label', 'hero_button_link', 'hero_image_description',
            ], true)) {
                continue;
            }
            if (str_starts_with($key, 'seo_default_') || ($legalPage && str_starts_with($key, 'section_'))) {
                continue;
            }
            $fields[] = Textarea::make('copy.'.$key)
                ->label(match ($key) {
                    'compare_annual_servicing_and_copy_9' => 'AMC card description',
                    'explore_office_ac_building_copy_11' => 'Commercial cooling card description',
                    default => Str::headline($key),
                })
                ->rows(strlen($default) > 90 ? 3 : 2)
                ->maxLength(2000)
                ->placeholder($default);
        }

        return $schema->components([
            ...($emailTemplate ? [
                Section::make('Email appearance')->schema([
                    ColorPicker::make('copy.brand_background')->label('Brand bar background')->hex()->regex('/^#[0-9a-fA-F]{6}$/D'),
                    ColorPicker::make('copy.brand_foreground')->label('Brand bar text')->hex()->regex('/^#[0-9a-fA-F]{6}$/D'),
                    Select::make('copy.email_alignment')->label('Text alignment')->options(['left' => 'Left', 'center' => 'Center']),
                ])->columns(3)->columnSpanFull(),
            ] : []),
            ...($group === 'shared' ? [
                Section::make('Default appliance images')->schema(array_map(
                    fn (string $slug) => static::image('copy.appliance_fallbacks.'.$slug)->label(Str::headline($slug)),
                    ['ac', 'refrigerator', 'washing-machine', 'microwave', 'geyser', 'tv', 'office-ac', 'other'],
                ))->columns(2)->columnSpanFull()->collapsed(),
            ] : []),
            ...($group === 'home' ? [
                Section::make('Homepage banner')->description('Manage the homepage headline, image and primary button here.')
                    ->schema([
                        TextInput::make('copy.hero_heading')->label('Headline')->maxLength(255)
                            ->placeholder(config('site_copy.home.hero_heading')),
                        Textarea::make('copy.hero_description')->label('Description')->rows(3)->maxLength(2000)
                            ->placeholder(config('site_copy.home.hero_description')),
                        TextInput::make('copy.hero_button_label')->label('Button label')->maxLength(100)
                            ->placeholder(config('site_copy.home.hero_button_label')),
                        TextInput::make('copy.hero_button_link')->label('Button page path')->maxLength(250)
                            ->regex(SiteContent::LOCAL_LINK_PATTERN)->placeholder('/services'),
                        static::image('page_image')->label('Banner image'),
                        TextInput::make('copy.hero_image_description')->label('Image description for accessibility')
                            ->maxLength(255)->placeholder(config('site_copy.home.hero_image_description')),
                    ])->columns(2)->columnSpanFull(),
                Section::make('Service slider')->schema([
                    Toggle::make('copy.slider_autoplay')->label('Autoplay'),
                    TextInput::make('copy.slider_speed')->label('Time between slides (seconds)')
                        ->numeric()->minValue(3)->maxValue(30)->default(5),
                    TextInput::make('copy.slider_desktop')->label('Cards on desktop')
                        ->integer()->minValue(1)->maxValue(6)->default(5),
                ])->columns(3)->columnSpanFull(),
            ] : []),
            ...($layout ? [
                static::layoutField('copy.layout', 'Page layout', $layout, $group),
                ...array_map(
                    fn (string $key) => static::layoutField('copy.layout_groups.'.$key, $layout[$key].' layout', $layoutGroups[$key], $group, $key),
                    array_keys($layoutGroups),
                ),
            ] : []),
            ...($customPage ? [
                TextInput::make('key')->label('Page slug')
                    ->helperText('Public URL uses /pages/ followed by this slug.')
                    ->formatStateUsing(fn (?string $state) => Str::after($state ?? '', 'page:'))
                    ->dehydrateStateUsing(fn (string $state) => 'page:'.$state)
                    ->disabled($record !== null)
                    ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D')->maxLength(100)->required()
                    ->rule(fn () => fn ($attribute, $value, $fail) => SitePage::where('key', 'page:'.$value)->exists() ? $fail('This slug is already in use.') : null),
                TextInput::make('copy.title')->label('Page title')->required()->maxLength(150),
                Toggle::make('published')->label('Publish page')->default(false),
                Repeater::make('copy.sections')->label('Page sections')->schema([
                    TextInput::make('heading')->maxLength(200),
                    Textarea::make('body')->required()->maxLength(12000),
                ])->defaultItems(1)->minItems(1)->columnSpanFull(),
            ] : []),
            ...($group === 'shared' ? [
                Section::make('Header and footer navigation')
                    ->schema([
                        ...static::navigationFields('header'),
                        ...static::navigationFields('footer'),
                        TextInput::make('copy.booking_destination')->label('Booking button destination')
                            ->placeholder('/services')->maxLength(250)->regex(SiteContent::LOCAL_LINK_PATTERN),
                        TextInput::make('copy.contact_destination')->label('Contact button destination when no phone is set')
                            ->placeholder('/contact')->maxLength(250)->regex(SiteContent::LOCAL_LINK_PATTERN),
                        Toggle::make('copy.hide_header_call')->label('Hide header call or contact button'),
                        Toggle::make('copy.hide_header_information')->label('Hide top information bar'),
                        Toggle::make('copy.hide_header_booking')->label('Hide header booking button'),
                        Select::make('copy.header_action_order')->label('Header button order')
                            ->options(['call_first' => 'Call, then booking', 'booking_first' => 'Booking, then call'])
                            ->default('call_first'),
                        Select::make('copy.header_action_position')->label('Header button position')
                            ->options(['after_menu' => 'After navigation', 'before_menu' => 'Before navigation'])
                            ->default('after_menu'),
                        Toggle::make('copy.hide_footer_contacts')->label('Hide footer contact links'),
                        Toggle::make('copy.hide_footer_social')->label('Hide footer social links'),
                        Select::make('copy.footer_layout')->label('Footer layout')
                            ->options(['inline' => 'Inline', 'stacked' => 'Stacked'])->default('inline'),
                        Select::make('copy.header_style')->label('Header behavior')
                            ->options(['sticky' => 'Sticky', 'static' => 'Scroll with page'])->default('sticky'),
                        ColorPicker::make('copy.header_background')->label('Header background')->hex()->regex('/^#[0-9a-fA-F]{6}$/D'),
                        ColorPicker::make('copy.footer_background')->label('Footer background')->hex()->regex('/^#[0-9a-fA-F]{6}$/D'),
                    ])->columnSpanFull(),
            ] : []),
            ...($legalPage ? [
                Repeater::make('copy.sections')
                    ->label('Policy sections')
                    ->schema([
                        TextInput::make('heading')->required()->maxLength(200),
                        Textarea::make('body')->required()->maxLength(12000),
                    ])
                    ->defaultItems(0)
                    ->minItems(1)
                    ->columnSpanFull(),
            ] : []),
            static::image('page_image')
                ->label(match ($group) {
                    'home' => 'Default homepage banner image',
                    'about' => 'About page illustration',
                    default => 'Page image',
                })
                ->visible($customPage || $group === 'about')
                ->columnSpanFull(),
            Section::make($group === 'shared' ? 'Shared Website Copy' : 'Public Page Copy')
                ->description($emailTemplate
                    ? 'Use :kind and :reference to insert request details. Blank fields use the defaults.'
                    : 'Leave any field blank to use its default. Changes appear on the website when saved.')
                ->schema($fields)->visible(! $customPage)->columns(2)->columnSpanFull(),
            Section::make('Search and social')
                ->schema([
                    TextInput::make('seo_title')->label('SEO title')->maxLength(120)->placeholder(config('site_copy.'.$group.'.seo_default_title') ?? 'Use default page title')
                        ->helperText('Aim for a clear, unique title around 50–60 characters.'),
                    Textarea::make('seo_description')->label('Meta description')->maxLength(320)->placeholder(config('site_copy.'.$group.'.seo_default_description') ?? 'Use default page description')
                        ->helperText('Write a short, useful summary around 150–160 characters.'),
                    Toggle::make('indexable')->label('Allow search indexing')
                        ->helperText('Preview and private pages always remain excluded. For Service Details this applies to all categories.'),
                ])->visible(! $emailTemplate && ! in_array($group, ['shared', 'book', 'confirmation'], true))->columnSpanFull(),
            static::image('social_image')
                ->label($group === 'shared' ? 'Default social sharing image' : 'Social sharing image')
                ->visible(! $emailTemplate && ! in_array($group, ['book', 'confirmation'], true))
                ->columnSpanFull(),
        ]);
    }

    private static function layoutField(string $name, string $label, array $sections, string $page, ?string $group = null): Repeater
    {
        return Repeater::make($name)->label($label)
            ->helperText('Drag rows to change their order. Add text or hide optional sections. Required sections remain visible. Omitted built-in sections are added at the end.')
            ->schema([
                Select::make('type')->label('Section')->options($sections + ['text' => 'Text section'])->required()->live(),
                Toggle::make('hidden')->label('Hide section')
                    ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) =>
                        $get('type') !== 'text' && ! app(SiteContent::class)->requiredSection($page, $group, $get('type') ?? '')),
                TextInput::make('heading')->maxLength(200)
                    ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) => $get('type') === 'text'),
                Textarea::make('body')->required()->maxLength(12000)
                    ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) => $get('type') === 'text'),
            ])->defaultItems(0)->maxItems(30)->columnSpanFull();
    }

    private static function navigationFields(string $position): array
    {
        return [
            Toggle::make("copy.{$position}_custom")
                ->label('Use custom '.$position.' links')->live(),
            Repeater::make("copy.{$position}_links")
                ->label(ucfirst($position).' links')
                ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get): bool => (bool) $get("copy.{$position}_custom"))
                ->schema([
                    TextInput::make('label')->required()->maxLength(40),
                    TextInput::make('url')->label('Page path')->required()->maxLength(250)
                        ->regex(SiteContent::LOCAL_LINK_PATTERN)->placeholder('/services'),
                ])->columns(2)->defaultItems(0)->maxItems($position === 'header' ? 8 : 16),
        ];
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
                    default => str_starts_with($state, 'page:') ? '/pages/'.Str::after($state, 'page:') : Str::headline($state),
                }),
            TextColumn::make('seo_title')->label('Custom SEO title')->placeholder('Default'),
        ])->recordActions([
            EditAction::make()->slideOver()->mutateRecordDataUsing(function (array $data, SitePage $record): array {
                if (config('site_layouts.'.$record->key)) {
                    $content = app(SiteContent::class);
                    $data['copy']['layout'] = $content->layoutSections($record->key);
                    foreach (array_keys(config('site_layout_groups.'.$record->key, [])) as $group) {
                        $data['copy']['layout_groups'][$group] = $content->layoutSections($record->key, $group);
                    }
                }

                return $data;
            }),
        ])->defaultSort('id')->paginationPageOptions([25]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageSitePages::route('/')];
    }
}
