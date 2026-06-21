<?php

namespace App\Application\UseCases;

use App\Application\DTOs\Input\ProcessOrderPaymentInputDTO;
use App\Application\Ports\EventDispatcherInterface;
use App\Application\Ports\PaymentGatewayInterface;
use App\Domain\Events\CheckoutPaymentProcessed;
use App\Domain\Repositories\OrderRepositoryInterface;

class ProcessOrderPaymentUseCase
{
    public function __construct(
        private readonly PaymentGatewayInterface $paymentGateway,
        private readonly OrderRepositoryInterface $orderRepository,
        private readonly EventDispatcherInterface $eventDispatcher
    ) {}

    public function execute(ProcessOrderPaymentInputDTO $input): void
    {
        $order = $input->order;

        $paymentSuccess = $this->paymentGateway->processPayment($order->getTotalAmount());

        if ($paymentSuccess) {
            $order->complete();
        } else {
            $order->fail();
        }

        $this->orderRepository->save($order);

        $this->eventDispatcher->dispatch(
            new CheckoutPaymentProcessed($order, $input->customerEmail, $paymentSuccess)
        );
    }
}
