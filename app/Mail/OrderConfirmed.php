<?php

namespace App\Mail;

use App\Domain\Entities\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly Order $order)
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Order Confirmed - ' . $this->order->getId(),
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: '<h1>Your order ' . $this->order->getId() . ' has been confirmed!</h1><p>Total: ' . $this->order->getTotalAmount() . ' cents</p>'
        );
    }
}
