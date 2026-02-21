<?php

namespace App\Contracts;

interface ProductRepositoryInterface
{
    /**
     * obtiene todos los productos o uno especifico
     */
    public function getProducts(?int $id = null): array;

    /**
     * crea producto con SP
     */
    public function createProductWithSP(array $data);

    /**
     * crea producto con Eloquent
     */
    public function createProductWithEloquent(array $data);

    /**
     * Actualizar producto con SP
     */
    public function updateProductWithSP(int $id, array $data): bool;

    /**
     * actualiza producto con Eloquent
     */
    public function updateProductWithEloquent(int $id, array $data): bool;

    /**
     * elimina producto con SP
     */
    public function deleteProductWithSP(int $id): bool;

    /**
     * elimina producto con Eloquent
     */
    public function deleteProductWithEloquent(int $id): bool;

    /**
     * busca productos por nombre
     */
    public function searchProducts(string $query): array;

    /**
     * obtiene productos con stock bajo
     */
    public function getLowStockProducts(): array;

    /**
     * obtiene productos por categoria
     */
    public function getProductsByCategory(string $categoria): array;

    /**
     * ajusta stock de un producto
     */
    public function adjustStock(int $id, int $cantidad, string $motivo): bool;
}
