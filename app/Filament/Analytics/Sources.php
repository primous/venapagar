<?php

namespace App\Filament\Analytics;

use App\Support\Analytics\StatsPeriod;

class Sources extends RankingWidget
{
    protected static ?int $sort = 5;

    private const TYPES = [
        'direct' => 'accès direct', 'search' => 'moteur de recherche', 'social' => 'réseau social',
        'referral' => 'site référent', 'campaign' => 'campagne', 'ads' => 'publicité', 'email' => 'e-mail', 'ai' => 'assistant IA',
    ];

    public function heading(): string
    {
        return 'Origine des visiteurs';
    }

    public function description(): ?string
    {
        return 'D’où arrivent les visites : Google, réseaux sociaux, liens, campagnes UTM ou accès direct.';
    }

    public function columns(): array
    {
        return ['Source', 'Visites', 'Campagne'];
    }

    public function rows(StatsPeriod $period): array
    {
        return (clone $period->views())
            ->where('is_entry', true)
            ->selectRaw('source, source_type, MAX(utm_campaign) as campaign, COUNT(*) as n')
            ->groupBy('source', 'source_type')
            ->orderByDesc('n')
            ->limit(12)
            ->get()
            ->map(fn ($r) => [
                'label' => $r->source,
                'sub' => self::TYPES[$r->source_type] ?? $r->source_type,
                'value' => (int) $r->n,
                'second' => $r->campaign ?: '—',
            ])
            ->all();
    }
}
