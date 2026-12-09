<?php

namespace App\Filament\Analytics;

use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Order;
use App\Models\StoveAdviceRequest;
use App\Models\WinterPlan;
use App\Support\Analytics\StatsPeriod;

class FormsConversion extends RankingWidget
{
    protected static ?int $sort = 10;

    public function heading(): string
    {
        return 'Formulaires : envois et conversion';
    }

    public function description(): ?string
    {
        return 'Nombre d’envois de chaque formulaire, rapporté aux visites de sa page.';
    }

    public function columns(): array
    {
        return ['Formulaire', 'Envois', 'Conversion'];
    }

    public function rows(StatsPeriod $period): array
    {
        $between = [$period->from, $period->to];
        $forms = [
            ['Commande', 'checkout', Order::class],
            ['Conseil poêle', 'stove_advice', StoveAdviceRequest::class],
            ['Plan Hiver', 'winter_plan', WinterPlan::class],
            ['Contact', 'contact', ContactMessage::class],
        ];

        $rows = [];
        foreach ($forms as [$label, $type, $model]) {
            $sent = $model::query()->whereBetween('created_at', $between)->count();
            $visits = (clone $period->views())->where('page_type', $type)->distinct()->count('session_hash');
            $rows[] = [
                'label' => $label,
                'sub' => $visits.' visite'.($visits > 1 ? 's' : '').' de la page',
                'value' => $sent,
                'second' => $visits ? round(min(100, $sent / $visits * 100), 1).' %' : '—',
            ];
        }

        $rows[] = [
            'label' => 'Newsletter',
            'sub' => 'pied de page',
            'value' => NewsletterSubscriber::query()->whereBetween('created_at', $between)->count(),
            'second' => '—',
        ];

        return $rows;
    }

    public function emptyText(): string
    {
        return 'Aucun formulaire envoyé sur cette période.';
    }
}
