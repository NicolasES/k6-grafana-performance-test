<?php

namespace App\Application\DTOs\Input;

use App\Domain\Entities\Order;

class SendOrderConfirmationEmailInputDTO
{
    public function __construct(
        public readonly Order $order,
        public readonly string $customerEmail
    ) {}
}
