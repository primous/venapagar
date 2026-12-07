<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order)
    {
        $this->locale('es');
    }

    public function envelope(): Envelope
    {
        $statusLabel = $this->order->status->label('es');

        return new Envelope(
            subject: 'Actualización de tu pedido '.$this->order->order_number.': '.$statusLabel.' — VenaPagar',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-status-updated-html',
            text: 'emails.order-status-updated',
        );
    }
}
