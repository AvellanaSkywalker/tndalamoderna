<?php

namespace App\Contracts;

interface CustomerRepositoryInterface
{
    public function getAllCustomers(): array;

    public function getCustomerById(int $id);

    public function createCustomer(array $data);

    public function updateCustomer(int $id, array $data): bool;

    public function deleteCustomer(int $id): bool;

    public function searchCustomers(string $query): array;

    public function getCustomerPurchases(int $customerId): array;

    public function getActiveCustomers(): array;
}
