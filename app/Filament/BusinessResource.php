<?php

namespace App\Filament;

use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Tables\Enums\PaginationMode;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

abstract class BusinessResource extends Resource
{
    protected static function image(string $name = 'image'): FileUpload
    {
        return FileUpload::make($name)->disk(config('filesystems.media_disk'))->directory('business')->visibility('public')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(3072)->rule('dimensions:max_width=4096,max_height=4096')->preventFilePathTampering();
    }

    protected static function publication(): array
    {
        return [TextInput::make('position')->integer()->minValue(0)->default(0)->required(), Toggle::make('active')->default(false)->inline(false)];
    }

    protected static function basicTable(Table $table): Table
    {
        return $table->paginationMode(PaginationMode::Simple)->recordActions([EditAction::make()->slideOver()]);
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }
}
