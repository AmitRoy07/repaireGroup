<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BookingOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected int|array|null $columns = 5;

    protected function getStats(): array
    {
        $counts = Booking::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $stats = [Stat::make('Total bookings', (string) $counts->sum())->url(url('/admin/bookings'))];
        foreach (['Pending' => 'warning', 'Confirmed' => 'info', 'Completed' => 'success', 'Cancelled' => 'danger'] as $name => $color) {
            $stats[] = Stat::make($name, (string) ($counts[$name] ?? 0))->color($color);
        }

        return $stats;
    }
}
