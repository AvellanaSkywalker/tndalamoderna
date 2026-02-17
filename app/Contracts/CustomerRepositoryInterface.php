<?php

namespace App\Contracts;

interface CustomerRepositoryInterface
{
    /**
     * Obtener todos los clientes
     */
    public function getAllCustomers(): array;

    /**
     * Obtener un cliente por ID
     */
    public function getCustomerById(int $id);

    /**
     * Crear un nuevo cliente
     */
    public function createCustomer(array $data);

    /**
     * Actualizar un cliente existente
     */
    public function updateCustomer(int $id, array $data): bool;

    /**
     * Eliminar un cliente (soft delete)
     */
    public function deleteCustomer(int $id): bool;

    /**
     * Buscar clientes por nombre o teléfono
     */
    public function searchCustomers(string $query): array;

    /**
     * Obtener historial de compras de un cliente
     */
    public function getCustomerPurchases(int $customerId): array;

    /**
     * Obtener clientes activos
     */
    public function getActiveCustomers(): array;
}
