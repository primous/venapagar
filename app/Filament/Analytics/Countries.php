<?php

namespace App\Filament\Analytics;

use App\Support\Analytics\StatsPeriod;

class Countries extends RankingWidget
{
    protected static ?int $sort = 6;

    public function heading(): string
    {
        return 'Pays et régions';
    }

    public function description(): ?string
    {
        return 'Localisation déduite du fuseau horaire et de la langue du navigateur (sans adresse IP).';
    }

    public function columns(): array
    {
        return ['Pays', 'Visites', 'Visiteurs'];
    }

    public function rows(StatsPeriod $period): array
    {
        return (clone $period->views())
            ->selectRaw('country, region, COUNT(DISTINCT session_hash) as n, COUNT(DISTINCT visitor_hash) as visitors')
            ->groupBy('country', 'region')
            ->orderByDesc('n')
            ->limit(12)
            ->get()
            ->map(fn ($r) => [
                'label' => StatsPeriod::flag($r->country).' '.StatsPeriod::countryName($r->country),
                'sub' => $r->region,
                'value' => (int) $r->n,
                'second' => (int) $r->visitors,
            ])
            ->all();
    }
}
