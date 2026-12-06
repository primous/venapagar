<?php

namespace App\Actions;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportCsvAction
{
    public function exportOrders(?string $universe = null): StreamedResponse
    {
        $filename = 'venapagar-pedidos-'.($universe ?: 'todos').'-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($universe): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Commande', 'Date', 'Client', 'E-mail', 'Statut', 'Paiement', 'Total EUR', 'Univers'], ';');

            Order::query()
                ->with('items')
                ->when($universe, fn (Builder $q) => $q->whereHas('items', fn (Builder $iq) => $iq->where('universe', $universe)))
                ->latest()
                ->chunk(200, function ($orders) use ($out): void {
                    foreach ($orders as $order) {
                        $universes = $order->items->pluck('universe.value')->unique()->implode(', ');
                        fputcsv($out, [
                            $order->order_number,
                            $order->created_at->format('d/m/Y H:i'),
                            $order->customer_name,
                            $order->customer_email,
                            $order->status->label(),
                            $order->payment_method->label(),
                            number_format((float) $order->total, 2, ',', ''),
                            $universes,
                        ], ';');
                    }
                });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportCustomers(?string $universe = null): StreamedResponse
    {
        $filename = 'venapagar-clientes-'.($universe ?: 'todos').'-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($universe): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID', 'Nom', 'E-mail', 'Téléphone', 'Rôle', 'Commandes'], ';');

            User::query()
                ->withCount('orders')
                ->when($universe, fn (Builder $q) => $q->whereHas('orders.items', fn (Builder $iq) => $iq->where('universe', $universe)))
                ->chunk(200, function ($users) use ($out): void {
                    foreach ($users as $user) {
                        fputcsv($out, [
                            $user->id,
                            $user->name,
                            $user->email,
                            $user->phone ?? '',
                            $user->role?->label() ?? 'Client',
                            $user->orders_count,
                        ], ';');
                    }
                });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
