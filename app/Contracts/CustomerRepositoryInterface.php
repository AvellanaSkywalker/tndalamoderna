<?php

namespace App\Contracts;

interface CustomerRepositoryInterface
{
    /**
     * obtiene todos los clientes
     */
    public function getAllCustomers(): array;

    /**
     * obtiene un cliente por ID
     */
    public function getCustomerById(int $id);

    /**
     * crea un nuevo cliente
     */
    public function createCustomer(array $data);

    /**
     * actualiza un cliente existente
     */
    public function updateCustomer(int $id, array $data): bool;

    /**
     * elimina un cliente (soft delete)
     */
    public function deleteCustomer(int $id): bool;

    /**
     * busca clientes por nombre o telefono
     */
    public function searchCustomers(string $query): array;

    /**
     * obtiene historial de compras de un cliente
     */
    public function getCustomerPurchases(int $customerId): array;

    /**
     * obtiene clientes activos
     */
    public function getActiveCustomers(): array;
}
