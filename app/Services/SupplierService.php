<?php

namespace App\Services;

use App\Contracts\SupplierRepositoryInterface;

class SupplierService
{
    public function __construct(
        private SupplierRepositoryInterface $supplierRepository
    ) {}

    /**
     * Obtener todos los proveedores
     */
    public function getAllSuppliers(): array
    {
        return $this->supplierRepository->getAllSuppliers();
    }

    /**
     * Obtener un proveedor por ID
     */
    public function getSupplierById(int $id)
    {
        return $this->supplierRepository->getSupplierById($id);
    }

    /**
     * Crear un nuevo proveedor
     */
    public function createSupplier(array $data)
    {
        $this->validateSupplierData($data);
        return $this->supplierRepository->createSupplier($data);
    }

    /**
     * Actualizar un proveedor
     */
    public function updateSupplier(int $id, array $data): bool
    {
        return $this->supplierRepository->updateSupplier($id, $data);
    }

    /**
     * Eliminar un proveedor
     */
    public function deleteSupplier(int $id): bool
    {
        // Validar que no tenga productos activos
        $products = $this->supplierRepository->getSupplierProducts($id);

        if (count($products) > 0) {
            throw new \Exception(
                'No se puede eliminar el proveedor porque tiene productos asociados'
            );
        }

        return $this->supplierRepository->deleteSupplier($id);
    }

    /**
     * Obtener productos de un proveedor
     */
    public function getSupplierProducts(int $supplierId): array
    {
        return $this->supplierRepository->getSupplierProducts($supplierId);
    }

    /**
     * Obtener proveedores activos
     */
    public function getActiveSuppliers(): array
    {
        return $this->supplierRepository->getActiveSuppliers();
    }

    /**
     * Buscar proveedores
     */
    public function searchSuppliers(string $query): array
    {
        if (strlen($query) < 3) {
            throw new \InvalidArgumentException('La búsqueda debe tener al menos 3 caracteres');
        }

        return $this->supplierRepository->searchSuppliers($query);
    }

    /**
     * Validar datos del proveedor
     */
    private function validateSupplierData(array $data): void
    {
        if (isset($data['Codigo_Postal'])) {
            if ($data['Codigo_Postal'] < 1000 || $data['Codigo_Postal'] > 99999) {
                throw new \InvalidArgumentException(
                    'El código postal debe ser un número válido entre 1000 y 99999'
                );
            }
        }

        if (isset($data['Telefono_Proveedor'])) {
            if (!preg_match('/^[0-9]{10,15}$/', $data['Telefono_Proveedor'])) {
                throw new \InvalidArgumentException(
                    'El teléfono debe tener entre 10 y 15 dígitos'
                );
            }
        }
    }
}
