<?php

namespace App\Repositories;

use App\Contracts\SupplierRepositoryInterface;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SupplierRepository implements SupplierRepositoryInterface
{
    public function getAllSuppliers(): array
    {
        try {
            return Supplier::orderBy('Nombre_Proveedor')->get()->toArray();
        } catch (\Exception $e) {
            Log::error('Error al obtener proveedores', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function getSupplierById(int $id)
    {
        try {
            return Supplier::findOrFail($id);
        } catch (\Exception $e) {
            Log::error('Error al obtener proveedor', ['id' => $id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function createSupplier(array $data)
    {
        try {
            DB::beginTransaction();
            $supplier = Supplier::create($data);
            DB::commit();
            return $supplier;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al crear proveedor', ['data' => $data, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function updateSupplier(int $id, array $data): bool
    {
        try {
            DB::beginTransaction();
            $supplier = Supplier::findOrFail($id);
            $supplier->update($data);
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al actualizar proveedor', [
                'id' => $id,
                'data' => $data,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function deleteSupplier(int $id): bool
    {
        try {
            DB::beginTransaction();
            $supplier = Supplier::findOrFail($id);
            $supplier->delete();
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al eliminar proveedor', ['id' => $id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function getSupplierProducts(int $supplierId): array
    {
        try {
            $products = DB::select(
                "SELECT * FROM Productos_Cat WHERE ID_Prove = ? ORDER BY Nombre_Producto",
                [$supplierId]
            );

            return $products;
        } catch (\Exception $e) {
            Log::error('Error al obtener productos del proveedor', [
                'supplier_id' => $supplierId,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function getActiveSuppliers(): array
    {
        try {
            return Supplier::where('Proveedor_Activo', true)
                ->orderBy('Nombre_Proveedor')
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            Log::error('Error al obtener proveedores activos', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function searchSuppliers(string $query): array
    {
        try {
            return Supplier::where('Nombre_Proveedor', 'LIKE', "%{$query}%")
                ->orWhere('Descripcion_Proveedor', 'LIKE', "%{$query}%")
                ->orWhere('Telefono_Proveedor', 'LIKE', "%{$query}%")
                ->orderBy('Nombre_Proveedor')
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            Log::error('Error al buscar proveedores', ['query' => $query, 'error' => $e->getMessage()]);
            throw $e;
        }
    }
}
