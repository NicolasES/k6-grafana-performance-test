<?php

namespace App\Application\DTOs\Input;

class CheckoutInputDTO
{
    /**
     * @param CheckoutItemDTO[] $items
     */
    public function __construct(
        public readonly array $items,
        public readonly string $customerEmail
    ) {}
}
