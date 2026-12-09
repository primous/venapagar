<?php

namespace App\Filament\Analytics;

use App\Support\Analytics\StatsPeriod;

class TopPages extends RankingWidget
{
    protected static ?int $sort = 4;

    public function heading(): string
    {
        return 'Pages les plus vues';
    }

    public function description(): ?string
    {
        return 'Chaque page du site, avec ses vues et ses visiteurs uniques.';
    }

    public function columns(): array
    {
        return ['Page', 'Vues', 'Visiteurs'];
    }

    public function rows(StatsPeriod $period): array
    {
        return (clone $period->views())
            ->selectRaw('path, MAX(title) as title, COUNT(*) as n, COUNT(DISTINCT visitor_hash) as visitors')
            ->groupBy('path')
            ->orderByDesc('n')
            ->limit(15)
            ->get()
            ->map(fn ($r) => [
                'label' => trim(preg_replace('/\s+[—–|-]\s+VenaPagar.*$/u', '', (string) $r->title)) ?: $r->path,
                'sub' => $r->path,
                'value' => (int) $r->n,
                'second' => (int) $r->visitors,
                'url' => url($r->path),
            ])
            ->all();
    }
}
