<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderPlaced extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order, public bool $forCustomer = true) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->forCustomer
                ? "Recibimos tu pedido #{$this->order->number} – Biofema"
                : "Nuevo pedido #{$this->order->number} de {$this->order->business_name}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.order-placed');
    }
}
