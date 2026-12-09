<?php

namespace App\Filament\Analytics;

use App\Support\Analytics\StatsPeriod;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class Devices extends ChartWidget
{
    use InteractsWithPageFilters;

    protected static bool $isDiscovered = false;

    protected static ?int $sort = 7;

    protected ?string $heading = 'Appareils';

    protected ?string $maxHeight = '240px';

    public function getDescription(): ?string
    {
        return 'Part des visites par type d’appareil.';
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $p = StatsPeriod::fromFilters($this->pageFilters);
        $rows = (clone $p->views())
            ->selectRaw('device, COUNT(DISTINCT session_hash) as n')
            ->groupBy('device')
            ->pluck('n', 'device');

        $labels = ['mobile' => 'Mobile', 'desktop' => 'Ordinateur', 'tablet' => 'Tablette'];

        return [
            'datasets' => [[
                'data' => array_map(fn ($k) => (int) ($rows[$k] ?? 0), array_keys($labels)),
                'backgroundColor' => ['#C24903', '#0B5ED7', '#F1AE35'],
            ]],
            'labels' => array_values($labels),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['position' => 'bottom']],
            'scales' => ['x' => ['display' => false], 'y' => ['display' => false]],
        ];
    }
}
