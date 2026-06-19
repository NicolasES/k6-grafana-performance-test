<?php

namespace App\Application\UseCases;

use App\Application\DTOs\Input\CheckoutInputDTO;
use App\Application\DTOs\Output\CheckoutOutputDTO;
use App\Application\Ports\EmailSenderInterface;
use App\Application\Ports\PaymentGatewayInterface;
use App\Domain\Entities\Order;
use App\Domain\Entities\OrderItem;
use App\Domain\Repositories\OrderRepositoryInterface;
use App\Domain\Repositories\ProductRepositoryInterface;
use Exception;

use App\Application\Ports\DatabaseTransactionInterface;

class ProcessCheckoutUseCase
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
        private readonly OrderRepositoryInterface $orderRepository,
        private readonly PaymentGatewayInterface $paymentGateway,
        private readonly EmailSenderInterface $emailSender,
        private readonly DatabaseTransactionInterface $transaction
    ) {}

    public function execute(CheckoutInputDTO $input): CheckoutOutputDTO
    {
        return $this->transaction->execute(function () use ($input) {
            $order = Order::create();

            foreach ($input->items as $itemDto) {
                // Pessimistic lock on product
                $product = $this->productRepository->findByIdWithLock($itemDto->productId);
                
                if (!$product) {
                    throw new Exception("Product not found: {$itemDto->productId}");
                }

                // Execute domain business rule
                $product->decreaseStock($itemDto->quantity);

                $orderItem = OrderItem::create(
                    $itemDto->productId, 
                    $itemDto->quantity, 
                    $product->getPrice()
                );

                $order->addItem($orderItem);

                // Persist the product changes immediately (stock reduced)
                $this->productRepository->save($product);
            }

            // Simulate payment
            $paymentSuccess = $this->paymentGateway->processPayment($order->getTotalAmount());

            if ($paymentSuccess) {
                $order->complete();
            } else {
                $order->fail();
            }

            // Persist order with items
            $this->orderRepository->save($order);

            // Send email
            if ($paymentSuccess) {
                $this->emailSender->sendOrderConfirmation($input->customerEmail, $order);
            }

            return new CheckoutOutputDTO(
                $order->getId(),
                $order->getStatus(),
                $order->getTotalAmount()
            );
        });
    }
}
