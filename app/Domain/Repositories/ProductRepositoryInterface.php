<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\Product;

interface ProductRepositoryInterface
{
    public function findByIdWithLock(int $id): ?Product;
    public function save(Product $product): void;
}
