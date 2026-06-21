<?php

namespace App\Application\UseCases;

use App\Application\DTOs\Input\CheckoutInputDTO;
use App\Application\DTOs\Output\CheckoutOutputDTO;
use App\Domain\Entities\Order;
use App\Domain\Entities\OrderItem;
use App\Domain\Repositories\OrderRepositoryInterface;
use App\Domain\Repositories\ProductRepositoryInterface;
use App\Domain\Events\CheckoutInitiated;
use App\Application\Ports\EventDispatcherInterface;
use App\Application\Ports\DatabaseTransactionInterface;
use Exception;

class ProcessEventDrivenCheckoutUseCase
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
        private readonly OrderRepositoryInterface $orderRepository,
        private readonly DatabaseTransactionInterface $transaction,
        private readonly EventDispatcherInterface $eventDispatcher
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

            // Persist order with items
            $this->orderRepository->save($order);

            // Dispatch event to process payment and email asynchronously
            $this->eventDispatcher->dispatch(new CheckoutInitiated($order, $input->customerEmail));

            return new CheckoutOutputDTO(
                $order->getId(),
                $order->getStatus(),
                $order->getTotalAmount()
            );
        });
    }
}
