<?php

namespace App\Contracts;

interface SupplierRepositoryInterface
{
    /**
     * obtiene todos los proveedores
     */
    public function getAllSuppliers(): array;

    /**
     * obtiene un proveedor por ID
     */
    public function getSupplierById(int $id);

    /**
     * crea un nuevo proveedor
     */
    public function createSupplier(array $data);

    /**
     * actualiza un proveedor existente
     */
    public function updateSupplier(int $id, array $data): bool;

    /**
     * elimina un proveedor (soft delete)
     */
    public function deleteSupplier(int $id): bool;

    /**
     * obtiene productos de un proveedor
     */
    public function getSupplierProducts(int $supplierId): array;

    /**
     * obtiene proveedores activos
     */
    public function getActiveSuppliers(): array;

    /**
     * busca proveedores por nombre
     */
    public function searchSuppliers(string $query): array;
}
