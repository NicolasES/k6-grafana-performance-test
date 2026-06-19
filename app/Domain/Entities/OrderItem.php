<?php

namespace App\Domain\Entities;

use ReflectionClass;

class OrderItem
{
    private ?int $id;
    private int $productId;
    private int $quantity;
    private int $unitPrice;

    public function __construct(int $id, int $productId, int $quantity, int $unitPrice)
    {
        $this->id = $id;
        $this->productId = $productId;
        $this->quantity = $quantity;
        $this->unitPrice = $unitPrice;
    }

    public static function create(int $productId, int $quantity, int $unitPrice): self
    {
        $instance = (new ReflectionClass(self::class))->newInstanceWithoutConstructor();
        $instance->id = null;
        $instance->productId = $productId;
        $instance->quantity = $quantity;
        $instance->unitPrice = $unitPrice;
        
        return $instance;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getUnitPrice(): int
    {
        return $this->unitPrice;
    }

    public function getTotalPrice(): int
    {
        return $this->quantity * $this->unitPrice;
    }
}
