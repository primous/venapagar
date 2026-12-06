<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoveAdviceRequest;
use App\Models\WinterPlan;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VenaPagarStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $pendingOrders = Order::query()->where('status', OrderStatus::Pending->value)->count();
        $totalRevenue = (float) Order::query()
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->sum('total');
        $lowStock = Product::query()->whereColumn('stock', '<=', 'low_stock_threshold')->count();
        $unreadInbox = ContactMessage::query()->where('is_read', false)->count()
            + StoveAdviceRequest::query()->where('is_handled', false)->count();
        $winterPlans = WinterPlan::query()->count();

        return [
            Stat::make('Commandes en attente', (string) $pendingOrders)
                ->description('En attente de préparation ou de paiement')
                ->color($pendingOrders > 0 ? 'warning' : 'success'),
            Stat::make('Chiffre d’affaires total', number_format($totalRevenue, 2, ',', '.').' €')
                ->description('Bois & PS5 cumulés')
                ->color('primary'),
            Stat::make('Produits en stock faible', (string) $lowStock)
                ->description('Sous le seuil d’alerte')
                ->color($lowStock > 0 ? 'danger' : 'success'),
            Stat::make('Demandes à traiter', (string) $unreadInbox)
                ->description("Messages + conseils · {$winterPlans} Plan Hiver"),
        ];
    }
}
