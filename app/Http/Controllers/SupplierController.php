<?php

namespace App\Http\Controllers;

use App\Services\SupplierService;
use App\Http\Requests\CreateSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use Illuminate\Http\JsonResponse;

class SupplierController extends Controller
{
    public function __construct(
        private SupplierService $supplierService
    ) {}

    /**
     * GET /api/proveedores
     * Listar todos los proveedores
     */
    public function index(): JsonResponse
    {
        try {
            $suppliers = $this->supplierService->getAllSuppliers();

            return response()->json([
                'data' => $suppliers
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener proveedores',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/proveedores/{id}
     * Ver un proveedor específico
     */
    public function show(int $id): JsonResponse
    {
        try {
            $supplier = $this->supplierService->getSupplierById($id);

            return response()->json([
                'data' => $supplier
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Proveedor no encontrado',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * POST /api/proveedores
     * Crear un nuevo proveedor
     */
    public function store(CreateSupplierRequest $request): JsonResponse
    {
        try {
            $supplier = $this->supplierService->createSupplier($request->validated());

            return response()->json([
                'message' => 'Proveedor creado exitosamente',
                'data' => $supplier
            ], 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear proveedor',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * PUT /api/proveedores/{id}
     * Actualizar un proveedor existente
     */
    public function update(UpdateSupplierRequest $request, int $id): JsonResponse
    {
        try {
            $this->supplierService->updateSupplier($id, $request->validated());

            return response()->json([
                'message' => 'Proveedor actualizado exitosamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar proveedor',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * DELETE /api/proveedores/{id}
     * Eliminar un proveedor
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->supplierService->deleteSupplier($id);

            return response()->json([
                'message' => 'Proveedor eliminado exitosamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar proveedor',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * GET /api/proveedores/{id}/productos
     * Obtener productos de un proveedor
     */
    public function products(int $id): JsonResponse
    {
        try {
            $products = $this->supplierService->getSupplierProducts($id);

            return response()->json([
                'data' => $products
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener productos del proveedor',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
