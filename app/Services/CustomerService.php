<?php

namespace App\Services;

use App\Contracts\CustomerRepositoryInterface;

class CustomerService
{
    public function __construct(
        private CustomerRepositoryInterface $customerRepository
    ) {}

    /**
     * Obtener todos los clientes
     */
    public function getAllCustomers(): array
    {
        return $this->customerRepository->getAllCustomers();
    }

    /**
     * Obtener un cliente por ID
     */
    public function getCustomerById(int $id)
    {
        return $this->customerRepository->getCustomerById($id);
    }

    /**
     * Crear un nuevo cliente
     */
    public function createCustomer(array $data)
    {
        $this->validateCustomerData($data);
        return $this->customerRepository->createCustomer($data);
    }

    /**
     * Actualizar un cliente
     */
    public function updateCustomer(int $id, array $data): bool
    {
        return $this->customerRepository->updateCustomer($id, $data);
    }

    /**
     * Eliminar un cliente
     */
    public function deleteCustomer(int $id): bool
    {
        return $this->customerRepository->deleteCustomer($id);
    }

    /**
     * Buscar clientes
     */
    public function searchCustomers(string $query): array
    {
        if (strlen($query) < 3) {
            throw new \InvalidArgumentException('La búsqueda debe tener al menos 3 caracteres');
        }

        return $this->customerRepository->searchCustomers($query);
    }

    /**
     * Obtener historial de compras
     */
    public function getCustomerPurchases(int $customerId): array
    {
        return $this->customerRepository->getCustomerPurchases($customerId);
    }

    /**
     * Obtener clientes activos
     */
    public function getActiveCustomers(): array
    {
        return $this->customerRepository->getActiveCustomers();
    }

    /**
     * Validar datos del cliente
     */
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
