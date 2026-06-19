<?php

namespace App\Application\Ports;

use App\Domain\Entities\Order;

interface EmailSenderInterface
{
    public function sendOrderConfirmation(string $email, Order $order): void;
}
