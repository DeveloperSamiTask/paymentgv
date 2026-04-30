<?php

namespace App\Mail;

use App\Models\Cart;
use App\Models\Cliente;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderPaidSummaryMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public Order $order,
        public Cart $cart,
        public ?Cliente $client
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirmacion de Compra - La Granja Villa',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-paid-summary',
        );
    }
}
