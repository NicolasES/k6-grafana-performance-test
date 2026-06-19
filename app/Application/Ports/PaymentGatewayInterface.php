<?php

namespace App\Application\Ports;

interface PaymentGatewayInterface
{
    public function processPayment(int $amount): bool;
}
