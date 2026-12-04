<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Hemos recibido tu pedido '.$this->order->order_number.' — VenaPagar',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-confirmed-html',
            text: 'emails.order-confirmed',
        );
    }
}
