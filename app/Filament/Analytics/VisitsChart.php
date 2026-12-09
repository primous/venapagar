<?php

namespace App\Filament\Analytics;

use App\Support\Analytics\StatsPeriod;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class VisitsChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected static bool $isDiscovered = false;

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Fréquentation';

    protected ?string $maxHeight = '280px';

    public function getDescription(): ?string
    {
        return 'Visiteurs uniques, visites et pages vues sur la période.';
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $p = StatsPeriod::fromFilters($this->pageFilters);
        $rows = (clone $p->views())
            ->selectRaw($p->bucketSql().' as b, COUNT(*) as views, COUNT(DISTINCT visitor_hash) as visitors, COUNT(DISTINCT session_hash) as sessions')
            ->groupBy('b')
            ->get()
            ->keyBy('b');

        $buckets = $p->buckets();
        $series = fn (string $k) => array_map(fn ($b) => (int) ($rows[$b]->{$k} ?? 0), array_keys($buckets));

        return [
            'datasets' => [
                ['label' => 'Visiteurs uniques', 'data' => $series('visitors'), 'borderColor' => '#C24903', 'backgroundColor' => 'rgba(194,73,3,0.12)', 'fill' => true, 'tension' => 0.3],
                ['label' => 'Visites', 'data' => $series('sessions'), 'borderColor' => '#0B5ED7', 'backgroundColor' => 'transparent', 'tension' => 0.3],
                ['label' => 'Pages vues', 'data' => $series('views'), 'borderColor' => '#6E6E6E', 'backgroundColor' => 'transparent', 'borderDash' => [4, 4], 'tension' => 0.3],
            ],
            'labels' => array_values($buckets),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['position' => 'bottom']],
            'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
        ];
    }
}
