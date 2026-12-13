<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\Setting;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SettingResource extends BusinessResource
{
    protected static ?string $model = Setting::class;

    protected static ?int $navigationSort = 8;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('manage-administration') ?? false;
    }

    public static function canCreate(): bool
    {
        return static::canViewAny() && ! Setting::exists();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('business_name')->maxLength(255)->default('Repair Group')->required(),
            static::image('logo'),
            static::image('faq_image')->label('Booking FAQ image')->helperText('Shown beneath the booking help heading on the home page.'),
            TextInput::make('faq_image_alt')->label('Booking FAQ image description')->maxLength(255)->helperText('Describe the image for visitors using a screen reader.'),
            TextInput::make('phone')->maxLength(255)->tel()->regex('/^\+?[0-9]{8,15}$/D'),
            TextInput::make('whatsapp')->maxLength(255)->regex('/^[1-9][0-9]{7,14}$/D')->helperText('Include country code, digits only'),
            TextInput::make('email')->maxLength(255)->email(),
            TextInput::make('notification_email')->maxLength(255)->email(),
            TextInput::make('address')->maxLength(255),
            TextInput::make('hours')->maxLength(255),
            TextInput::make('areas')->maxLength(255),
            KeyValue::make('social_links')->keyLabel('Network')->valueLabel('HTTPS link')->columnSpanFull()->rules([fn () => function ($attribute, $value, $fail) {
                foreach ($value ?? [] as $link) {
                    if (! is_string($link) || ! str_starts_with($link, 'https://') || ! filter_var($link, FILTER_VALIDATE_URL)) {
                        $fail('Use HTTPS links only.');
                    }
                }
            }]),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->columns([
            TextColumn::make('business_name')->sortable()->searchable()->wrap(),
            TextColumn::make('phone')->sortable()->wrap(),
            TextColumn::make('email')->sortable()->wrap(),
            TextColumn::make('areas')->sortable()->wrap(),
        ])->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageSettings::route('/')];
    }
}
