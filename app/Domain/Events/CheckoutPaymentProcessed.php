<?php

namespace App\Domain\Events;

use App\Domain\Entities\Order;

class CheckoutPaymentProcessed
{
    public function __construct(
        public readonly Order $order,
        public readonly string $customerEmail,
        public readonly bool $paymentSuccess
    ) {}
}
