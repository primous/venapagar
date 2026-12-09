<?php

namespace App\Filament\Analytics;

use App\Models\Order;
use App\Support\Analytics\StatsPeriod;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class TrafficOverview extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    protected static bool $isDiscovered = false;

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected function getColumns(): int|array
    {
        return ['default' => 2, 'md' => 3, '2xl' => 6];
    }

    protected function getStats(): array
    {
        $now = StatsPeriod::fromFilters($this->pageFilters);
        $before = $now->previous();
        $cur = $this->figures($now);
        $prev = $this->figures($before);
        $spark = $this->sparkline($now);

        return [
            $this->stat('Visiteurs uniques', $cur['visitors'], $prev['visitors'], Heroicon::OutlinedUsers)->chart($spark['visitors']),
            $this->stat('Visites', $cur['sessions'], $prev['sessions'], Heroicon::OutlinedCursorArrowRays)->chart($spark['sessions']),
            $this->stat('Pages vues', $cur['views'], $prev['views'], Heroicon::OutlinedDocumentText)->chart($spark['views']),
            $this->stat('Pages par visite', $cur['pages_per_visit'], $prev['pages_per_visit'], Heroicon::OutlinedSquare3Stack3d, decimals: 1),
            $this->stat('Taux de rebond', $cur['bounce'], $prev['bounce'], Heroicon::OutlinedArrowUturnLeft, suffix: ' %', lowerIsBetter: true),
            $this->stat('Conversion (commandes)', $cur['conversion'], $prev['conversion'], Heroicon::OutlinedShoppingBag, suffix: ' %', decimals: 1)
                ->description($cur['orders'].' commande'.($cur['orders'] > 1 ? 's' : '').' · '.$this->delta($cur['conversion'], $prev['conversion'])),
        ];
    }

    /**
     * @return array{visitors: int, sessions: int, views: int, pages_per_visit: float, bounce: float, orders: int, conversion: float}
     */
    private function figures(StatsPeriod $p): array
    {
        $views = (clone $p->views())->count();
        $visitors = (clone $p->views())->distinct()->count('visitor_hash');
        $sessions = (clone $p->views())->distinct()->count('session_hash');

        $single = DB::query()
            ->fromSub((clone $p->views())->select('session_hash')->groupBy('session_hash')->havingRaw('COUNT(*) = 1'), 's')
            ->count();

        $orders = Order::query()
            ->whereBetween('created_at', [$p->from, $p->to])
            ->when($p->universe !== 'all', fn ($q) => $q->whereHas('items.product', fn ($q) => $q->where('universe', $p->universe)))
            ->count();

        return [
            'visitors' => $visitors,
            'sessions' => $sessions,
            'views' => $views,
            'pages_per_visit' => $sessions ? round($views / $sessions, 1) : 0.0,
            'bounce' => $sessions ? round($single / $sessions * 100) : 0.0,
            'orders' => $orders,
            'conversion' => $sessions ? round($orders / $sessions * 100, 1) : 0.0,
        ];
    }

    /**
     * @return array{visitors: list<int>, sessions: list<int>, views: list<int>}
     */
    private function sparkline(StatsPeriod $p): array
    {
        $rows = (clone $p->views())
            ->selectRaw($p->bucketSql().' as b, COUNT(*) as views, COUNT(DISTINCT visitor_hash) as visitors, COUNT(DISTINCT session_hash) as sessions')
            ->groupBy('b')
            ->get()
            ->keyBy('b');

        $out = ['visitors' => [], 'sessions' => [], 'views' => []];
        foreach (array_keys($p->buckets()) as $b) {
            foreach ($out as $k => $_) {
                $out[$k][] = (int) ($rows[$b]->{$k} ?? 0);
            }
        }

        return $out;
    }

    private function stat(string $label, int|float $value, int|float $previous, Heroicon $icon, string $suffix = '', int $decimals = 0, bool $lowerIsBetter = false): Stat
    {
        $up = $value > $previous;
        $good = $value == $previous ? null : ($up xor $lowerIsBetter);

        return Stat::make($label, number_format($value, $decimals, ',', '.').$suffix)
            ->icon($icon)
            ->description($this->delta($value, $previous))
            ->descriptionIcon($value == $previous ? null : ($up ? Heroicon::ArrowTrendingUp : Heroicon::ArrowTrendingDown))
            ->color($good === null ? 'gray' : ($good ? 'success' : 'danger'));
    }

    private function delta(int|float $value, int|float $previous): string
    {
        if ($previous == 0) {
            return $value > 0 ? 'nouveau' : 'pas de données avant';
        }

        $pct = round(($value - $previous) / $previous * 100);

        return ($pct > 0 ? '+' : '').$pct.' % vs période préc.';
    }
}
