<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentBookings extends TableWidget
{
    public static function canView(): bool
    {
        return auth()->user()?->hasModulePermission('bookings') ?? false;
    }

    protected static ?int $sort = 5;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table->query(Booking::query()->latest('created_at')->latest('id')->limit(5))->paginated(false)->columns([
            TextColumn::make('reference'),
            TextColumn::make('name'),
            TextColumn::make('service_name'),
            TextColumn::make('date'),
            TextColumn::make('status')->badge(),
        ])->recordUrl(fn ($record) => url('/admin/bookings?tableAction=edit&tableActionRecord='.$record->id));
    }
}
