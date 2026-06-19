<?php

namespace App\Domain\Entities;

use ReflectionClass;

class Order
{
    private ?int $id;
    private string $status;
    private int $totalAmount;
    /** @var OrderItem[] */
    private array $items;

    public function __construct(int $id, string $status = 'pending')
    {
        $this->id = $id;
        $this->status = $status;
        $this->totalAmount = 0;
        $this->items = [];
    }

    public static function create(string $status = 'pending'): self
    {
        $instance = (new ReflectionClass(self::class))->newInstanceWithoutConstructor();
        $instance->id = null;
        $instance->status = $status;
        $instance->totalAmount = 0;
        $instance->items = [];
        
        return $instance;
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getTotalAmount(): int
    {
        return $this->totalAmount;
    }

    /**
     * @return OrderItem[]
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function addItem(OrderItem $item): void
    {
        $this->items[] = $item;
        $this->totalAmount += $item->getTotalPrice();
    }

    public function complete(): void
    {
        $this->status = 'completed';
    }

    public function fail(): void
    {
        $this->status = 'failed';
    }
}
