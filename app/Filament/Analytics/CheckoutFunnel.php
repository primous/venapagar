<?php

namespace App\Filament\Analytics;

use App\Models\Order;
use App\Support\Analytics\StatsPeriod;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\Widget;

/** How many visits reach each step of the 4-step checkout form, and where people give up. */
class CheckoutFunnel extends Widget
{
    use InteractsWithPageFilters;

    protected static bool $isDiscovered = false;

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.analytics.checkout-funnel';

    public const STEPS = [1 => 'Tus datos', 2 => 'Resumen', 3 => 'Pago', 4 => 'Confirmación'];

    protected function getViewData(): array
    {
        $p = StatsPeriod::fromFilters($this->pageFilters);

        $reached = (clone $p->formEvents('checkout'))
            ->where('action', 'view')
            ->selectRaw('step, COUNT(DISTINCT session_hash) as n')
            ->groupBy('step')
            ->pluck('n', 'step');

        // A visit that reached step 3 also went through steps 1 and 2, even if a beacon was lost.
        $counts = [];
        $carry = 0;
        foreach (array_reverse(array_keys(self::STEPS)) as $step) {
            $carry = max($carry, (int) ($reached[$step] ?? 0));
            $counts[$step] = $carry;
        }
        ksort($counts);

        $submitted = (clone $p->formEvents('checkout'))->where('action', 'submit')->distinct()->count('session_hash');
        $errors = (clone $p->formEvents('checkout'))->where('action', 'error')->count();
        $orders = Order::query()->whereBetween('created_at', [$p->from, $p->to])->count();
        $cartVisits = (clone $p->views())->where('page_type', 'cart')->distinct()->count('session_hash');

        $rows = [['label' => 'Panier consulté', 'hint' => 'visites de la page panier', 'n' => $cartVisits]];
        foreach (self::STEPS as $step => $label) {
            $rows[] = ['label' => "Étape {$step} · {$label}", 'hint' => null, 'n' => $counts[$step]];
        }
        $rows[] = ['label' => 'Commande envoyée', 'hint' => 'clic sur « Confirmar pedido »', 'n' => max($submitted, 0)];
        $rows[] = ['label' => 'Commande enregistrée', 'hint' => 'commandes créées sur la période', 'n' => $orders];

        $start = max(1, $counts[1]);
        $worst = null;
        foreach ($rows as $i => &$row) {
            $prev = $i > 0 ? $rows[$i - 1]['n'] : null;
            $row['pct'] = $i === 0 ? null : round($row['n'] / $start * 100);
            $row['drop'] = ($i > 1 && $prev > 0) ? round(($prev - $row['n']) / $prev * 100) : null;
            if ($i > 1 && $row['drop'] !== null && $row['drop'] > 0 && ($worst === null || $row['drop'] > $rows[$worst]['drop'])) {
                $worst = $i;
            }
        }
        unset($row);

        $max = max(1, ...array_column($rows, 'n'));

        return compact('rows', 'max', 'errors', 'worst') + ['started' => $counts[1], 'orders' => $orders];
    }
}
