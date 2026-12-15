<?php

namespace App\Filament\Widgets;

use App\Models\Enquiry;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentEnquiries extends TableWidget
{
    public static function canView(): bool
    {
        return auth()->user()?->hasModulePermission('enquiries') ?? false;
    }

    protected static ?int $sort = 6;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table->query(Enquiry::query()->latest('created_at')->latest('id')->limit(5))->paginated(false)->columns([
            TextColumn::make('type'),
            TextColumn::make('name'),
            TextColumn::make('company'),
            TextColumn::make('status')->badge(),
            TextColumn::make('created_at'),
        ])->recordUrl(fn ($record) => url('/admin/enquiries?tableAction=edit&tableActionRecord='.$record->id));
    }
}
