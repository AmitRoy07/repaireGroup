<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;

class BookingStatusChart extends ChartWidget
{
    public static function canView(): bool
    {
        return auth()->user()?->hasModulePermission('bookings') ?? false;
    }

    protected static ?int $sort = 3;

    protected ?string $heading = 'Bookings by status';

    protected ?string $description = 'All time, including demo records when present.';

    protected ?string $maxHeight = '220px';

    protected ?array $options = [
        'plugins' => ['legend' => ['display' => false]],
        'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
    ];

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $labels = ['Pending' => 'Pending', 'Confirmed' => 'Confirmed', 'In progress' => 'In progress', 'Completed' => 'Completed', 'Cancelled' => 'Cancelled'];
        $counts = Booking::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return [
            'labels' => array_values($labels),
            'datasets' => [[
                'label' => 'Bookings',
                'data' => array_map(fn ($key) => (int) ($counts[$key] ?? 0), array_keys($labels)),
                'backgroundColor' => ['#b45309', '#2563eb', '#6d28d9', '#0f766e', '#be123c'],
            ]],
        ];
    }

    public function getChartAssistiveContent(): string
    {
        $chart = $this->getCachedData();

        return collect($chart['labels'])->zip($chart['datasets'][0]['data'])
            ->map(fn ($entry) => $entry[0].': '.$entry[1])->implode('. ');
    }
}
