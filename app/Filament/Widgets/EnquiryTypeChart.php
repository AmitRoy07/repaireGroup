<?php

namespace App\Filament\Widgets;

use App\Models\Enquiry;
use Filament\Widgets\ChartWidget;

class EnquiryTypeChart extends ChartWidget
{
    public static function canView(): bool
    {
        return auth()->user()?->hasModulePermission('enquiries') ?? false;
    }

    protected static ?int $sort = 4;

    protected ?string $heading = 'Enquiries by type';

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
        $labels = ['contact' => 'Contact', 'amc' => 'Maintenance', 'commercial' => 'Commercial'];
        $counts = Enquiry::selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type');

        return [
            'labels' => array_values($labels),
            'datasets' => [[
                'label' => 'Enquiries',
                'data' => array_map(fn ($key) => (int) ($counts[$key] ?? 0), array_keys($labels)),
                'backgroundColor' => ['#2563eb', '#0f766e', '#7c3aed'],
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
