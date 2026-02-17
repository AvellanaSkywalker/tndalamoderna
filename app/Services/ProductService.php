<?php

namespace App\Services;

use App\Contracts\ProductRepositoryInterface;

class ProductService
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {}

    /**
     * Obtener todos los productos o uno específico
     */
    public function getProducts(?int $id = null): array
    {
        return $this->productRepository->getProducts($id);
    }

    /**
     * Crear producto (usa modo configurado: sp o eloquent)
     */
    public function createProduct(array $data)
    {
        $this->validateBusinessRules($data);

        $mode = config('app.sales_mode', 'sp');

        if ($mode === 'eloquent') {
            return $this->productRepository->createProductWithEloquent($data);
        }

        return $this->productRepository->createProductWithSP($data);
    }

    /**
     * Actualizar producto
     */
    public function updateProduct(int $id, array $data): bool
    {
        $mode = config('app.sales_mode', 'sp');

        if ($mode === 'eloquent') {
            return $this->productRepository->updateProductWithEloquent($id, $data);
        }

        return $this->productRepository->updateProductWithSP($id, $data);
    }

    /**
     * Eliminar producto
     */
    public function deleteProduct(int $id): bool
    {
        $mode = config('app.sales_mode', 'sp');

        if ($mode === 'eloquent') {
            return $this->productRepository->deleteProductWithEloquent($id);
        }

        return $this->productRepository->deleteProductWithSP($id);
    }

    /**
     * Buscar productos
     */
    public function searchProducts(string $query): array
    {
        if (strlen($query) < 3) {
            throw new \InvalidArgumentException('La búsqueda debe tener al menos 3 caracteres');
        }

        return $this->productRepository->searchProducts($query);
    }

    /**
     * Obtener productos con stock bajo
     */
    public function getLowStockProducts(): array
    {
        return $this->productRepository->getLowStockProducts();
    }

    /**
     * Obtener productos por categoría
     */
    public function getProductsByCategory(string $categoria): array
    {
        return $this->productRepository->getProductsByCategory($categoria);
    }

    /**
     * Ajustar stock
     */
    public function adjustStock(int $id, int $cantidad, string $motivo): bool
    {
        return $this->productRepository->adjustStock($id, $cantidad, $motivo);
    }

    /**
     * Validar reglas de negocio
     */
    private function validateBusinessRules(array $data): void
    {
        if (isset($data['p_venta']) && isset($data['p_compra'])) {
            if ($data['p_venta'] <= $data['p_compra']) {
                throw new \InvalidArgumentException(
                    'El precio de venta debe ser mayor al precio de compra'
                );
            }
        }

        if (isset($data['caducidad'])) {
            $caducidad = new \DateTime($data['caducidad']);
            if ($caducidad <= new \DateTime()) {
                throw new \InvalidArgumentException(
                    'La fecha de caducidad debe ser futura'
                );
            }
        }
    }
}
