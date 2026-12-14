<?php

namespace App\Services;

use App\Contracts\CustomerRepositoryInterface;

class CustomerService
{
    public function __construct(
        private CustomerRepositoryInterface $customerRepository
    ) {}

    public function getAllCustomers(): array
    {
        return $this->customerRepository->getAllCustomers();
    }

    public function getCustomerById(int $id)
    {
        return $this->customerRepository->getCustomerById($id);
    }

    public function createCustomer(array $data)
    {
        $this->validateCustomerData($data);
        return $this->customerRepository->createCustomer($data);
    }

    public function updateCustomer(int $id, array $data): bool
    {
        return $this->customerRepository->updateCustomer($id, $data);
    }

    public function deleteCustomer(int $id): bool
    {
        return $this->customerRepository->deleteCustomer($id);
    }

    public function searchCustomers(string $query): array
    {
        if (strlen($query) < 3) {
            throw new \InvalidArgumentException('La búsqueda debe tener al menos 3 caracteres');
        }

        return $this->customerRepository->searchCustomers($query);
    }

    public function getCustomerPurchases(int $customerId): array
    {
        return $this->customerRepository->getCustomerPurchases($customerId);
    }

    public function getActiveCustomers(): array
    {
        return $this->customerRepository->getActiveCustomers();
    }

    private function validateCustomerData(array $data): void
    {
        if (isset($data['Numero_Telefono'])) {
            if (!preg_match('/^[0-9]{10}$/', $data['Numero_Telefono'])) {
                throw new \InvalidArgumentException(
                    'El número de teléfono debe tener 10 dígitos'
                );
            }
        }
    }
}
