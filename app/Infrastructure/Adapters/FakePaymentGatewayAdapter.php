<?php

namespace App\Infrastructure\Adapters;

use App\Application\Ports\PaymentGatewayInterface;

class FakePaymentGatewayAdapter implements PaymentGatewayInterface
{
    public function processPayment(int $amount): bool
    {
        // Simulates a heavy HTTP call to a payment provider
        // Wait 200 milliseconds to hold the database lock and worker
        usleep(200000); 
        
        return true;
    }
}
