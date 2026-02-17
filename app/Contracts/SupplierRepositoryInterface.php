<?php

namespace App\Contracts;

interface SupplierRepositoryInterface
{
    /**
     * Obtener todos los proveedores
     */
    public function getAllSuppliers(): array;

    /**
     * Obtener un proveedor por ID
     */
    public function getSupplierById(int $id);

    /**
     * Crear un nuevo proveedor
     */
    public function createSupplier(array $data);

    /**
     * Actualizar un proveedor existente
     */
    public function updateSupplier(int $id, array $data): bool;

    /**
     * Eliminar un proveedor (soft delete)
     */
    public function deleteSupplier(int $id): bool;

    /**
     * Obtener productos de un proveedor
     */
    public function getSupplierProducts(int $supplierId): array;

    /**
     * Obtener proveedores activos
     */
    public function getActiveSuppliers(): array;

    /**
     * Buscar proveedores por nombre
     */
    public function searchSuppliers(string $query): array;
}
