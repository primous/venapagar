<?php

namespace App\Filament\Analytics;

use App\Support\Analytics\StatsPeriod;

class PageTypes extends RankingWidget
{
    protected static ?int $sort = 9;

    private const LABELS = [
        'home' => 'Accueil', 'product' => 'Fiches produit', 'category' => 'Catégories', 'search' => 'Recherche',
        'cart' => 'Panier', 'checkout' => 'Commande (formulaire)', 'order_confirmation' => 'Confirmation de commande',
        'order_tracking' => 'Suivi de commande', 'stove_advice' => 'Conseil poêle', 'winter_plan' => 'Plan Hiver',
        'contact' => 'Contact', 'faq' => 'FAQ', 'page' => 'Pages légales', 'account' => 'Compte client', 'other' => 'Autres',
    ];

    public function heading(): string
    {
        return 'Vues par type de page';
    }

    public function columns(): array
    {
        return ['Type de page', 'Vues', 'Visiteurs'];
    }

    public function rows(StatsPeriod $period): array
    {
        return (clone $period->views())
            ->selectRaw('page_type, COUNT(*) as n, COUNT(DISTINCT visitor_hash) as visitors')
            ->groupBy('page_type')
            ->orderByDesc('n')
            ->get()
            ->map(fn ($r) => ['label' => self::LABELS[$r->page_type] ?? $r->page_type, 'value' => (int) $r->n, 'second' => (int) $r->visitors])
            ->all();
    }
}
