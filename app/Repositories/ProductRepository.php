<?php

namespace App\Repositories;

use App\Contracts\ProductRepositoryInterface;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductRepository implements ProductRepositoryInterface
{
    public function getProducts(?int $id = null): array
    {
        try {
            $result = DB::select(
                'EXEC sp_gestion_inventario @accion = ?, @id_prod = ?',
                ['ver', $id]
            );

            return $result;
        } catch (\Exception $e) {
            Log::error('Error al obtener productos', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function createProductWithSP(array $data)
    {
        try {
            DB::statement(
                'EXEC sp_gestion_inventario
                    @accion = ?, @nombre = ?, @desc = ?, @id_prov = ?,
                    @p_compra = ?, @p_venta = ?, @cant = ?, @num_lote = ?, @caducidad = ?',
                [
                    'agregar',
                    $data['nombre'],
                    $data['desc'],
                    $data['id_prov'],
                    $data['p_compra'],
                    $data['p_venta'],
                    $data['cant'],
                    $data['num_lote'],
                    $data['caducidad']
                ]
            );

            $products = DB::select(
                'SELECT TOP 1 * FROM Productos_Cat WHERE Nombre_Producto = ? ORDER BY ID_Producto DESC',
                [$data['nombre']]
            );

            return $products[0] ?? null;
        } catch (\Exception $e) {
            Log::error('Error al crear producto con SP', [
                'data' => $data,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function createProductWithEloquent(array $data)
    {
        try {
            DB::beginTransaction();

            $producto = Product::create([
                'nombre' => $data['nombre'],
                'descripcion' => $data['desc'],
                'id_proveedor' => $data['id_prov'],
                'precio_compra' => $data['p_compra'],
                'precio_venta' => $data['p_venta'],
                'stock' => $data['cant'],
                'stock_minimo' => $data['stock_minimo'] ?? 5,
                'categoria' => $data['categoria'] ?? 'general'
            ]);

            if (isset($data['num_lote']) && isset($data['caducidad'])) {
                $producto->lotes()->create([
                    'numero_lote' => $data['num_lote'],
                    'fecha_caducidad' => $data['caducidad'],
                    'cantidad' => $data['cant']
                ]);
            }

            DB::commit();
            return $producto->fresh();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al crear producto con Eloquent', [
                'data' => $data,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function updateProductWithSP(int $id, array $data): bool
    {
        try {
            DB::statement(
                'EXEC sp_gestion_inventario
                    @accion = ?, @id_prod = ?, @nombre = ?, @desc = ?,
                    @p_compra = ?, @p_venta = ?, @cant = ?',
                [
                    'actualizar',
                    $id,
                    $data['nombre'] ?? null,
                    $data['desc'] ?? null,
                    $data['p_compra'] ?? null,
                    $data['p_venta'] ?? null,
                    $data['cant'] ?? null
                ]
            );

            return true;
        } catch (\Exception $e) {
            Log::error('Error al actualizar producto con SP', [
                'id' => $id,
                'data' => $data,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function updateProductWithEloquent(int $id, array $data): bool
    {
        try {
            $producto = Product::findOrFail($id);

            $updateData = array_filter([
                'nombre' => $data['nombre'] ?? null,
                'descripcion' => $data['desc'] ?? null,
                'precio_compra' => $data['p_compra'] ?? null,
                'precio_venta' => $data['p_venta'] ?? null,
                'stock' => $data['cant'] ?? null,
            ]);

            $producto->update($updateData);
            return true;
        } catch (\Exception $e) {
            Log::error('Error al actualizar producto con Eloquent', [
                'id' => $id,
                'data' => $data,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function deleteProductWithSP(int $id): bool
    {
        try {
            DB::statement(
                'EXEC sp_gestion_inventario @accion = ?, @id_prod = ?',
                ['eliminar', $id]
            );

            return true;
        } catch (\Exception $e) {
            Log::error('Error al eliminar producto con SP', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function deleteProductWithEloquent(int $id): bool
    {
        try {
            $producto = Product::findOrFail($id);
            $producto->delete();
            return true;
        } catch (\Exception $e) {
            Log::error('Error al eliminar producto con Eloquent', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function searchProducts(string $query): array
    {
        $products = DB::select(
            "SELECT * FROM Productos_Cat
             WHERE Nombre_Producto LIKE ? OR Descripcion_Producto LIKE ?
             ORDER BY Nombre_Producto",
            ["%{$query}%", "%{$query}%"]
        );

        return $products;
    }

    public function getLowStockProducts(): array
    {
        $products = DB::select(
            "SELECT * FROM Productos_Cat
             WHERE Cantidad <= stock_minimo
             ORDER BY Cantidad ASC"
        );

        return $products;
    }

    public function getProductsByCategory(string $categoria): array
    {
        $products = DB::select(
            "SELECT * FROM Productos_Cat
             WHERE categoria = ?
             ORDER BY Nombre_Producto",
            [$categoria]
        );

        return $products;
    }

    public function adjustStock(int $id, int $cantidad, string $motivo): bool
    {
        try {
            $producto = Product::findOrFail($id);
            $nuevoStock = $producto->stock + $cantidad;

            if ($nuevoStock < 0) {
                throw new \Exception('Stock insuficiente para realizar el ajuste');
            }

            $producto->update(['stock' => $nuevoStock]);

            Log::info('Ajuste de stock realizado', [
                'producto_id' => $id,
                'cantidad' => $cantidad,
                'stock_anterior' => $producto->stock,
                'stock_nuevo' => $nuevoStock,
                'motivo' => $motivo
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Error al ajustar stock', [
                'id' => $id,
                'cantidad' => $cantidad,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
}
