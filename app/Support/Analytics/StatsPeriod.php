<?php

namespace App\Support\Analytics;

use App\Models\AnalyticsFormEvent;
use App\Models\AnalyticsPageView;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;

/** The period and shop chosen in the filters of the admin "Statistiques" page. */
class StatsPeriod
{
    public const PERIODS = [
        'today' => "Aujourd'hui",
        '7d' => '7 derniers jours',
        '30d' => '30 derniers jours',
        '90d' => '90 derniers jours',
        '12m' => '12 derniers mois',
    ];

    public const UNIVERSES = [
        'all' => 'Tout le site',
        'lena' => 'Bois & chauffage',
        'ps5' => 'PlayStation 5',
    ];

    public function __construct(
        public readonly CarbonImmutable $from,
        public readonly CarbonImmutable $to,
        public readonly string $key,
        public readonly string $universe,
    ) {}

    /**
     * @param  array<string, mixed>|null  $filters
     */
    public static function fromFilters(?array $filters): self
    {
        $key = array_key_exists($filters['period'] ?? '', self::PERIODS) ? $filters['period'] : '30d';
        $universe = array_key_exists($filters['universe'] ?? '', self::UNIVERSES) ? $filters['universe'] : 'all';
        $now = CarbonImmutable::now();

        $from = match ($key) {
            'today' => $now->startOfDay(),
            '7d' => $now->subDays(6)->startOfDay(),
            '90d' => $now->subDays(89)->startOfDay(),
            '12m' => $now->subMonths(11)->startOfMonth(),
            default => $now->subDays(29)->startOfDay(),
        };

        return new self($from, $now, $key, $universe);
    }

    /** The same length of time just before, to compare. */
    public function previous(): self
    {
        $length = $this->from->diffInSeconds($this->to);

        return new self($this->from->subSeconds((int) $length + 1), $this->from->subSecond(), $this->key, $this->universe);
    }

    public function views(): Builder
    {
        return AnalyticsPageView::query()
            ->whereBetween('created_at', [$this->from, $this->to])
            ->when($this->universe !== 'all', fn (Builder $q) => $q->where('universe', $this->universe));
    }

    public function formEvents(string $form): Builder
    {
        return AnalyticsFormEvent::query()
            ->where('form', $form)
            ->whereBetween('created_at', [$this->from, $this->to]);
    }

    /** Group by hour for one day, by month for a year, by day otherwise. */
    public function bucket(): string
    {
        return match ($this->key) {
            'today' => 'hour',
            '12m' => 'month',
            default => 'day',
        };
    }

    /**
     * @return array<string, string> bucket key => label, in order
     */
    public function buckets(): array
    {
        $out = [];
        $cursor = $this->from;

        while ($cursor <= $this->to) {
            [$key, $label, $cursor] = match ($this->bucket()) {
                'hour' => [$cursor->format('Y-m-d H'), $cursor->format('H\h'), $cursor->addHour()],
                'month' => [$cursor->format('Y-m'), $cursor->locale('fr')->isoFormat('MMM YY'), $cursor->addMonth()],
                default => [$cursor->format('Y-m-d'), $cursor->format('d/m'), $cursor->addDay()],
            };
            $out[$key] = $label;
        }

        return $out;
    }

    /** SQL expression (SQLite and MySQL) giving the bucket key of created_at. */
    public function bucketSql(string $column = 'created_at'): string
    {
        $driver = AnalyticsPageView::query()->getConnection()->getDriverName();
        $format = match ($this->bucket()) {
            'hour' => ['%Y-%m-%d %H', '%Y-%m-%d %H'],
            'month' => ['%Y-%m', '%Y-%m'],
            default => ['%Y-%m-%d', '%Y-%m-%d'],
        };

        return $driver === 'sqlite'
            ? "strftime('{$format[0]}', {$column})"
            : "DATE_FORMAT({$column}, '{$format[1]}')";
    }

    public static function countryName(?string $code): string
    {
        if (! $code) {
            return 'Inconnu';
        }

        return class_exists(\Locale::class)
            ? (\Locale::getDisplayRegion('-'.$code, 'fr') ?: $code)
            : $code;
    }

    public static function flag(?string $code): string
    {
        if (! $code || ! preg_match('/^[A-Z]{2}$/', $code)) {
            return '🌐';
        }

        return mb_chr(0x1F1E6 + ord($code[0]) - 65).mb_chr(0x1F1E6 + ord($code[1]) - 65);
    }
}
