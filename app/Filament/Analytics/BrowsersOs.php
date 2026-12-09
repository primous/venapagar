<?php

namespace App\Filament\Analytics;

use App\Support\Analytics\StatsPeriod;

class BrowsersOs extends RankingWidget
{
    protected static ?int $sort = 8;

    public function heading(): string
    {
        return 'Navigateurs et systèmes';
    }

    public function columns(): array
    {
        return ['Navigateur · système', 'Visites'];
    }

    public function rows(StatsPeriod $period): array
    {
        return (clone $period->views())
            ->selectRaw('browser, os, COUNT(DISTINCT session_hash) as n')
            ->groupBy('browser', 'os')
            ->orderByDesc('n')
            ->limit(10)
            ->get()
            ->map(fn ($r) => ['label' => $r->browser.' · '.$r->os, 'value' => (int) $r->n])
            ->all();
    }
}
