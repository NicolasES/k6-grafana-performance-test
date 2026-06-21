<?php

namespace App\Listeners;

use App\Application\DTOs\Input\SendOrderConfirmationEmailInputDTO;
use App\Application\UseCases\SendOrderConfirmationEmailUseCase;
use App\Domain\Events\CheckoutPaymentProcessed;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendCheckoutConfirmationEmail implements ShouldQueue
{
    public function __construct(
        private readonly SendOrderConfirmationEmailUseCase $useCase
    ) {}

    public function handle(CheckoutPaymentProcessed $event): void
    {
        if ($event->paymentSuccess) {
            $this->useCase->execute(
                new SendOrderConfirmationEmailInputDTO($event->order, $event->customerEmail)
            );
        }
    }
}
