<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\Enquiry;
use Filament\Widgets\ChartWidget;

class RequestTrends extends ChartWidget
{
    public static function canView(): bool
    {
        $user = auth()->user();

        return ($user?->hasModulePermission('bookings') && $user->hasModulePermission('enquiries')) ?? false;
    }

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Incoming requests';

    protected ?string $description = 'Bookings and enquiries by submission date in Kolkata time. Includes demo records when present.';

    protected ?string $maxHeight = '250px';

    public ?string $filter = '30';

    protected ?array $options = ['scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]]];

    protected function getType(): string
    {
        return 'line';
    }

    protected function getFilters(): array
    {
        return ['7' => 'Last 7 days', '30' => 'Last 30 days', '90' => 'Last 90 days'];
    }

    protected function getData(): array
    {
        $days = isset($this->getFilters()[$this->filter]) ? (int) $this->filter : 30;
        $start = today()->subDays($days - 1);
        $dates = collect(range(0, $days - 1))->map(fn ($offset) => $start->copy()->addDays($offset));
        $datasets = [];
        foreach (['Bookings' => Booking::query(), 'Enquiries' => Enquiry::query()] as $label => $query) {
            $counts = $query->whereBetween('created_at', [$start, today()->endOfDay()])
                ->selectRaw('DATE(created_at) AS request_date, COUNT(*) AS total')
                ->groupByRaw('DATE(created_at)')->pluck('total', 'request_date');
            $color = $label === 'Bookings' ? '#2563eb' : '#0f766e';
            $datasets[] = [
                'label' => $label,
                'data' => $dates->map(fn ($date) => (int) ($counts[$date->toDateString()] ?? 0))->all(),
                'borderColor' => $color,
                'backgroundColor' => $color,
                'pointRadius' => 2,
            ];
        }

        return ['datasets' => $datasets, 'labels' => $dates->map(fn ($date) => $date->format('j M'))->all()];
    }

    public function getChartAssistiveContent(): string
    {
        return collect($this->getCachedData()['datasets'])
            ->map(fn ($series) => $series['label'].': '.array_sum($series['data']))->implode('. ');
    }
}
