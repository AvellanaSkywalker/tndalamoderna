<?php

namespace App\Http\Controllers;

use App\Services\BatchService;
use App\Http\Requests\CreateBatchRequest;
use App\Http\Requests\UpdateBatchRequest;
use Illuminate\Http\JsonResponse;

class BatchController extends Controller
{
    public function __construct(
        private BatchService $batchService
    ) {}

    /**
     * GET /api/lotes
     * Listar todos los lotes
     */
    public function index(): JsonResponse
    {
        try {
            $batches = $this->batchService->getAllBatches();

            return response()->json([
                'data' => $batches
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener lotes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/lotes/{id}
     * Ver un lote específico
     */
    public function show(int $id): JsonResponse
    {
        try {
            $batch = $this->batchService->getBatchById($id);

            return response()->json([
                'data' => $batch
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Lote no encontrado',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * POST /api/lotes
     * Registrar un nuevo lote
     */
    public function store(CreateBatchRequest $request): JsonResponse
    {
        try {
            $batch = $this->batchService->createBatch($request->validated());

            return response()->json([
                'message' => 'Lote creado exitosamente',
                'data' => $batch
            ], 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear lote',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * PUT /api/lotes/{id}
     * Actualizar un lote existente
     */
    public function update(UpdateBatchRequest $request, int $id): JsonResponse
    {
        try {
            $this->batchService->updateBatch($id, $request->validated());

            return response()->json([
                'message' => 'Lote actualizado exitosamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar lote',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * DELETE /api/lotes/{id}
     * Eliminar un lote
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->batchService->deleteBatch($id);

            return response()->json([
                'message' => 'Lote eliminado exitosamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar lote',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/lotes/producto/{productoId}
     * Obtener lotes de un producto específico
     */
    public function byProduct(int $productoId): JsonResponse
    {
        try {
            $batches = $this->batchService->getBatchesByProduct($productoId);

            return response()->json([
                'data' => $batches
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener lotes del producto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/lotes/proximos-vencer/{dias}
     * Obtener lotes próximos a vencer
     */
    public function expiringInDays(int $dias): JsonResponse
    {
        try {
            $batches = $this->batchService->getExpiringBatches($dias);

            return response()->json([
                'data' => $batches,
                'dias' => $dias
            ], 200);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener lotes próximos a vencer',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
