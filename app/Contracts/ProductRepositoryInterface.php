<?php

namespace App\Contracts;

interface ProductRepositoryInterface
{
    public function getProducts(?int $id = null): array;

    public function createProductWithSP(array $data);

    public function createProductWithEloquent(array $data);

    public function updateProductWithSP(int $id, array $data): bool;

    public function updateProductWithEloquent(int $id, array $data): bool;

    public function deleteProductWithSP(int $id): bool;

    public function deleteProductWithEloquent(int $id): bool;

    public function searchProducts(string $query): array;

    public function getLowStockProducts(): array;

    public function getProductsByCategory(string $categoria): array;

    public function adjustStock(int $id, int $cantidad, string $motivo): bool;
}
