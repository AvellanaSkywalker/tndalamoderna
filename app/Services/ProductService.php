<?php

namespace App\Services;

use App\Contracts\ProductRepositoryInterface;

class ProductService
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {}

    public function getProducts(?int $id = null): array
    {
        return $this->productRepository->getProducts($id);
    }

    public function createProduct(array $data)
    {
        $this->validateBusinessRules($data);

        $mode = config('app.inventory_mode', 'sp');

        if ($mode === 'eloquent') {
            return $this->productRepository->createProductWithEloquent($data);
        }

        return $this->productRepository->createProductWithSP($data);
    }

    public function updateProduct(int $id, array $data): bool
    {
        $mode = config('app.inventory_mode', 'sp');

        if ($mode === 'eloquent') {
            return $this->productRepository->updateProductWithEloquent($id, $data);
        }

        return $this->productRepository->updateProductWithSP($id, $data);
    }

    public function deleteProduct(int $id): bool
    {
        $mode = config('app.inventory_mode', 'sp');

        if ($mode === 'eloquent') {
            return $this->productRepository->deleteProductWithEloquent($id);
        }

        return $this->productRepository->deleteProductWithSP($id);
    }

    public function searchProducts(string $query): array
    {
        if (strlen($query) < 3) {
            throw new \InvalidArgumentException('La búsqueda debe tener al menos 3 caracteres');
        }

        return $this->productRepository->searchProducts($query);
    }

    public function getLowStockProducts(): array
    {
        return $this->productRepository->getLowStockProducts();
    }

    public function getProductsByCategory(string $categoria): array
    {
        return $this->productRepository->getProductsByCategory($categoria);
    }

    public function adjustStock(int $id, int $cantidad, string $motivo): bool
    {
        return $this->productRepository->adjustStock($id, $cantidad, $motivo);
    }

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
