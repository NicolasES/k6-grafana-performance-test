<?php

namespace App\Listeners;

use App\Application\DTOs\Input\ProcessOrderPaymentInputDTO;
use App\Application\UseCases\ProcessOrderPaymentUseCase;
use App\Domain\Events\CheckoutInitiated;
use Illuminate\Contracts\Queue\ShouldQueue;

class ProcessCheckoutPayment implements ShouldQueue
{
    public function __construct(
        private readonly ProcessOrderPaymentUseCase $useCase
    ) {}

    public function handle(CheckoutInitiated $event): void
    {
        $this->useCase->execute(
            new ProcessOrderPaymentInputDTO($event->order, $event->customerEmail)
        );
    }
}
