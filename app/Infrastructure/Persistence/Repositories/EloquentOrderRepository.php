<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Entities\Order;
use App\Domain\Repositories\OrderRepositoryInterface;
use App\Models\Order as OrderModel;
use App\Models\OrderItem as OrderItemModel;

class EloquentOrderRepository implements OrderRepositoryInterface
{
    public function save(Order $order): void
    {
        // Convert to Model
        $orderModel = $order->getId() 
            ? OrderModel::find($order->getId()) 
            : new OrderModel();

        if (!$orderModel) {
            return;
        }

        $orderModel->status = $order->getStatus();
        $orderModel->total_amount = $order->getTotalAmount();
        $orderModel->save();

        if (!$order->getId()) {
            $order->setId($orderModel->id);
        }

        // Handle items
        foreach ($order->getItems() as $item) {
            $itemModel = new OrderItemModel();
            $itemModel->order_id = $orderModel->id;
            $itemModel->product_id = $item->getProductId();
            $itemModel->quantity = $item->getQuantity();
            $itemModel->unit_price = $item->getUnitPrice();
            $itemModel->save();
        }
    }
}
