<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Entities\Product;
use App\Domain\Repositories\ProductRepositoryInterface;
use App\Models\Product as ProductModel;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function findByIdWithLock(int $id): ?Product
    {
        $productModel = ProductModel::lockForUpdate()->find($id);

        if (!$productModel) {
            return null;
        }

        return new Product(
            $productModel->id,
            $productModel->name,
            $productModel->price,
            $productModel->stock
        );
    }

    public function save(Product $product): void
    {
        $productModel = $product->getId() 
            ? ProductModel::find($product->getId()) 
            : new ProductModel();

        if ($productModel) {
            $productModel->name = $product->getName();
            $productModel->price = $product->getPrice();
            $productModel->stock = $product->getStock();
            $productModel->save();
        }
    }
}
