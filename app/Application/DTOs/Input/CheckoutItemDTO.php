<?php

namespace App\Application\DTOs\Input;

class CheckoutItemDTO
{
    public function __construct(
        public readonly int $productId,
        public readonly int $quantity
    ) {}
}
