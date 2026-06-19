<?php

namespace App\Application\DTOs\Output;

class CheckoutOutputDTO
{
    public function __construct(
        public readonly int $orderId,
        public readonly string $status,
        public readonly int $totalAmount
    ) {}
}
