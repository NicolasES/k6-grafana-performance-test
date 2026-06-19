<?php

namespace App\Infrastructure\Adapters;

use App\Application\Ports\EmailSenderInterface;
use App\Domain\Entities\Order;
use App\Mail\OrderConfirmed;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class LaravelEmailSenderAdapter implements EmailSenderInterface
{
    public function sendOrderConfirmation(string $email, Order $order): void
    {
        Log::info("Sending OrderConfirmation email to {$email} for Order ID {$order->getId()}");
        
        Mail::to($email)->send(new OrderConfirmed($order));
    }
}
