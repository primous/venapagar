<?php

namespace App\Filament\Analytics;

use App\Support\Analytics\StatsPeriod;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\Widget;

/** A ranked list with a proportional bar behind each row (top pages, sources, countries…). */
abstract class RankingWidget extends Widget
{
    use InteractsWithPageFilters;

    protected static bool $isDiscovered = false;

    protected string $view = 'filament.analytics.ranking';

    abstract public function heading(): string;

    public function description(): ?string
    {
        return null;
    }

    /** Column headers: [label column, value column, optional second value column]. */
    public function columns(): array
    {
        return ['Élément', 'Visites'];
    }

    /**
     * @return list<array{label: string, sub?: ?string, value: int|float, second?: string|int|null, url?: ?string}>
     */
    abstract public function rows(StatsPeriod $period): array;

    public function emptyText(): string
    {
        return 'Pas encore de données sur cette période.';
    }

    protected function getViewData(): array
    {
        $rows = $this->rows(StatsPeriod::fromFilters($this->pageFilters));
        $max = max(1, ...array_map(fn ($r) => (float) $r['value'], $rows ?: [['value' => 1]]));
        $total = array_sum(array_map(fn ($r) => (float) $r['value'], $rows));

        return compact('rows', 'max', 'total');
    }
}
