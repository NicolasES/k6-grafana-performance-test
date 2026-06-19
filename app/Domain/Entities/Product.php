<?php

namespace App\Domain\Entities;

use Exception;
use ReflectionClass;

class Product
{
    private ?int $id;
    private string $name;
    private int $price;
    private int $stock;

    public function __construct(int $id, string $name, int $price, int $stock)
    {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->stock = $stock;
    }

    public static function create(string $name, int $price, int $stock): self
    {
        $instance = (new ReflectionClass(self::class))->newInstanceWithoutConstructor();
        $instance->id = null;
        $instance->name = $name;
        $instance->price = $price;
        $instance->stock = $stock;
        
        return $instance;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function decreaseStock(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new Exception("Quantity must be greater than zero.");
        }

        if ($this->stock < $quantity) {
            throw new Exception("Insufficient stock for product: {$this->name}");
        }

        $this->stock -= $quantity;
    }
}
