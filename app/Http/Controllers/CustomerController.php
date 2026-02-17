<?php

namespace App\Http\Controllers;

use App\Services\CustomerService;
use App\Http\Requests\CreateCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use Illuminate\Http\JsonResponse;

class CustomerController extends Controller
{
    public function __construct(
        private CustomerService $customerService
    ) {}

    /**
     * GET /api/clientes
     * Listar todos los clientes
     */
    public function index(): JsonResponse
    {
        try {
            $customers = $this->customerService->getAllCustomers();

            return response()->json([
                'data' => $customers
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener clientes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/clientes/{id}
     * Ver un cliente específico
     */
    public function show(int $id): JsonResponse
    {
        try {
            $customer = $this->customerService->getCustomerById($id);

            return response()->json([
                'data' => $customer
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Cliente no encontrado',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * POST /api/clientes
     * Crear un nuevo cliente
     */
    public function store(CreateCustomerRequest $request): JsonResponse
    {
        try {
            $customer = $this->customerService->createCustomer($request->validated());

            return response()->json([
                'message' => 'Cliente creado exitosamente',
                'data' => $customer
            ], 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear cliente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * PUT /api/clientes/{id}
     * Actualizar un cliente existente
     */
    public function update(UpdateCustomerRequest $request, int $id): JsonResponse
    {
        try {
            $this->customerService->updateCustomer($id, $request->validated());

            return response()->json([
                'message' => 'Cliente actualizado exitosamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar cliente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * DELETE /api/clientes/{id}
     * Eliminar un cliente
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->customerService->deleteCustomer($id);

            return response()->json([
                'message' => 'Cliente eliminado exitosamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar cliente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/clientes/{id}/compras
     * Obtener historial de compras de un cliente
     */
    public function purchases(int $id): JsonResponse
    {
        try {
            $purchases = $this->customerService->getCustomerPurchases($id);

            return response()->json([
                'data' => $purchases
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener historial de compras',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
