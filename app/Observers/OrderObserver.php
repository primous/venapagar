<?php

namespace App\Observers;

use App\Mail\OrderStatusUpdatedMail;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;

class OrderObserver
{
    public function updated(Order $order): void
    {
        if (! $order->wasChanged(['status', 'payment_status']) || blank($order->customer_email)) {
            return;
        }

        try {
            Mail::to($order->customer_email)->send(new OrderStatusUpdatedMail($order));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
