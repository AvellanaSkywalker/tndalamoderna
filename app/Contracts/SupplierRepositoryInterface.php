<?php

namespace App\Contracts;

interface SupplierRepositoryInterface
{
    public function getAllSuppliers(): array;

    public function getSupplierById(int $id);

    public function createSupplier(array $data);

    public function updateSupplier(int $id, array $data): bool;

    public function deleteSupplier(int $id): bool;

    public function getSupplierProducts(int $supplierId): array;

    public function getActiveSuppliers(): array;

    public function searchSuppliers(string $query): array;
}
