<?php

namespace App\Domain\Events;

use App\Domain\Entities\Order;

class CheckoutInitiated
{
    public function __construct(
        public readonly Order $order,
        public readonly string $customerEmail
    ) {}
}
