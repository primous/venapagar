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
            Stat::make('Pedidos pendientes', (string) $pendingOrders)
                ->description('Pendientes de preparación o pago')
                ->color($pendingOrders > 0 ? 'warning' : 'success'),
            Stat::make('Ventas totales', number_format($totalRevenue, 2, ',', '.').' €')
                ->description('Leña & PS5 combinados')
                ->color('primary'),
            Stat::make('Productos en stock bajo', (string) $lowStock)
                ->description('Por debajo del umbral mínimo')
                ->color($lowStock > 0 ? 'danger' : 'success'),
            Stat::make('Consultas por atender', (string) $unreadInbox)
                ->description("Mensajes + asesoramientos · {$winterPlans} Plan Invierno"),
        ];
    }
}
