<?php

namespace App\Filament\Pages;

use App\Enums\UserRole;
use App\Filament\Analytics\BrowsersOs;
use App\Filament\Analytics\CheckoutFunnel;
use App\Filament\Analytics\Countries;
use App\Filament\Analytics\Devices;
use App\Filament\Analytics\FormsConversion;
use App\Filament\Analytics\PageTypes;
use App\Filament\Analytics\Sources;
use App\Filament\Analytics\TopPages;
use App\Filament\Analytics\TrafficOverview;
use App\Filament\Analytics\VisitsChart;
use App\Support\Analytics\StatsPeriod;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Pages\Dashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/** Site statistics: visitors, pages, traffic sources, countries, devices and the checkout funnel. */
class Statistics extends Dashboard
{
    use HasFiltersForm;

    protected static string $routePath = '/statistiques';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Statistiques';

    protected static ?string $title = 'Statistiques du site';

    protected static ?int $navigationSort = -1;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole(UserRole::Admin, UserRole::Gestionnaire) ?? false;
    }

    public function filtersForm(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('period')
                ->label('Période')
                ->options(StatsPeriod::PERIODS)
                ->default('30d')
                ->selectablePlaceholder(false),
            Select::make('universe')
                ->label('Boutique')
                ->options(StatsPeriod::UNIVERSES)
                ->default('all')
                ->selectablePlaceholder(false),
        ]);
    }

    public function getWidgets(): array
    {
        return [
            TrafficOverview::class,
            VisitsChart::class,
            CheckoutFunnel::class,
            TopPages::class,
            Sources::class,
            Countries::class,
            Devices::class,
            BrowsersOs::class,
            PageTypes::class,
            FormsConversion::class,
        ];
    }

    public function getColumns(): int|array
    {
        return ['default' => 1, 'lg' => 2];
    }
}
