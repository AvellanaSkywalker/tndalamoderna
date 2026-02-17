<?php

namespace App\Repositories;

use App\Contracts\CustomerRepositoryInterface;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CustomerRepository implements CustomerRepositoryInterface
{
    public function getAllCustomers(): array
    {
        try {
            return Customer::orderBy('Nombre')->get()->toArray();
        } catch (\Exception $e) {
            Log::error('Error al obtener clientes', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function getCustomerById(int $id)
    {
        try {
            return Customer::findOrFail($id);
        } catch (\Exception $e) {
            Log::error('Error al obtener cliente', ['id' => $id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function createCustomer(array $data)
    {
        try {
            return Customer::create($data);
        } catch (\Exception $e) {
            Log::error('Error al crear cliente', ['data' => $data, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function updateCustomer(int $id, array $data): bool
    {
        try {
            $customer = Customer::findOrFail($id);
            $customer->update($data);
            return true;
        } catch (\Exception $e) {
            Log::error('Error al actualizar cliente', [
                'id' => $id,
                'data' => $data,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function deleteCustomer(int $id): bool
    {
        try {
            $customer = Customer::findOrFail($id);
            $customer->delete();
            return true;
        } catch (\Exception $e) {
            Log::error('Error al eliminar cliente', ['id' => $id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function searchCustomers(string $query): array
    {
        try {
            return Customer::where('Nombre', 'LIKE', "%{$query}%")
                ->orWhere('Apellido_Paterno', 'LIKE', "%{$query}%")
                ->orWhere('Apellido_Materno', 'LIKE', "%{$query}%")
                ->orWhere('Numero_Telefono', 'LIKE', "%{$query}%")
                ->orderBy('Nombre')
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            Log::error('Error al buscar clientes', ['query' => $query, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function getCustomerPurchases(int $customerId): array
    {
        try {
            $purchases = DB::select(
                "SELECT v.*, 
                        COUNT(dv.id) as total_items,
                        SUM(dv.cantidad * dv.precio_unitario) as total
                 FROM Ventas v
                 LEFT JOIN Detalle_Venta dv ON v.id = dv.id_venta
                 WHERE v.id_cliente = ?
                 GROUP BY v.id, v.fecha, v.total, v.metodo_pago, v.id_cliente
                 ORDER BY v.fecha DESC",
                [$customerId]
            );

            return $purchases;
        } catch (\Exception $e) {
            Log::error('Error al obtener compras del cliente', [
                'customer_id' => $customerId,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function getActiveCustomers(): array
    {
        try {
            return Customer::where('Cliente_Activo', true)
                ->orderBy('Nombre')
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            Log::error('Error al obtener clientes activos', ['error' => $e->getMessage()]);
            throw $e;
        }
    }
}
