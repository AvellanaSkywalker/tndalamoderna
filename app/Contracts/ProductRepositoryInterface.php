<?php

namespace App\Contracts;

interface ProductRepositoryInterface
{
    /**
     * Obtener todos los productos o uno específico
     */
    public function getProducts(?int $id = null): array;

    /**
     * Crear producto con SP
     */
    public function createProductWithSP(array $data);

    /**
     * Crear producto con Eloquent
     */
    public function createProductWithEloquent(array $data);

    /**
     * Actualizar producto con SP
     */
    public function updateProductWithSP(int $id, array $data): bool;

    /**
     * Actualizar producto con Eloquent
     */
    public function updateProductWithEloquent(int $id, array $data): bool;

    /**
     * Eliminar producto con SP
     */
    public function deleteProductWithSP(int $id): bool;

    /**
     * Eliminar producto con Eloquent
     */
    public function deleteProductWithEloquent(int $id): bool;

    /**
     * Buscar productos por nombre
     */
    public function searchProducts(string $query): array;

    /**
     * Obtener productos con stock bajo
     */
    public function getLowStockProducts(): array;

    /**
     * Obtener productos por categoría
     */
    public function getProductsByCategory(string $categoria): array;

    /**
     * Ajustar stock de un producto
     */
    public function adjustStock(int $id, int $cantidad, string $motivo): bool;
}
