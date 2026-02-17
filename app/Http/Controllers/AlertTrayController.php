<?php

namespace App\Http\Controllers;

use App\Services\AlertService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AlertTrayController extends Controller
{
    public function __construct(
        private AlertService $alertService
    ) {}

    /**
     * POST /api/alertas-charola/generar
     * Generar alertas automáticas
     */
    public function generar(): JsonResponse
    {
        try {
            $this->alertService->generateAlerts();

            return response()->json([
                'message' => 'Alertas generadas correctamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al generar alertas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/alertas-charola
     * Obtener todas las alertas
     */
    public function index(): JsonResponse
    {
        try {
            $alertas = $this->alertService->getAllAlerts();

            return response()->json([
                'data' => $alertas
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener las alertas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/alertas-charola/{id}
     * Obtener una alerta específica
     */
    public function show(int $id): JsonResponse
    {
        try {
            $alerts = $this->alertService->getAllAlerts();
            $alert = collect($alerts)->firstWhere('id', $id);

            if (!$alert) {
                return response()->json([
                    'message' => 'Alerta no encontrada'
                ], 404);
            }

            return response()->json([
                'data' => $alert
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener la alerta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * POST /api/alertas-charola
     * Crear una alerta manualmente
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $alert = $this->alertService->createAlert($request->all());

            return response()->json([
                'message' => 'Alerta creada correctamente',
                'data' => $alert
            ], 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear alerta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * PUT /api/alertas-charola/{id}
     * Actualizar una alerta (no implementado en el original)
     */
    public function update(Request $request, int $id): JsonResponse
    {
        return response()->json([
            'message' => 'Actualización de alertas no implementada'
        ], 501);
    }

    /**
     * DELETE /api/alertas-charola/{id}
     * Eliminar una alerta
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->alertService->deleteAlert($id);

            return response()->json([
                'message' => 'Alerta eliminada correctamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar alerta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/alertas-charola/activas/todas
     * Obtener alertas activas (no resueltas)
     */
    public function getActive(): JsonResponse
    {
        try {
            $alertas = $this->alertService->getActiveAlerts();

            return response()->json([
                'data' => $alertas,
                'count' => count($alertas)
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener alertas activas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * PATCH /api/alertas-charola/{id}/resolver
     * Marcar alerta como resuelta
     */
    public function resolve(int $id): JsonResponse
    {
        try {
            $this->alertService->resolveAlert($id);

            return response()->json([
                'message' => 'Alerta marcada como resuelta'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al resolver alerta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/alertas-charola/tipo/{tipo}
     * Obtener alertas por tipo
     */
    public function porTipo(string $tipo): JsonResponse
    {
        try {
            $alertas = $this->alertService->getAlertsByType($tipo);

            return response()->json([
                'tipo' => $tipo,
                'data' => $alertas,
                'total' => count($alertas)
            ], 200);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener alertas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/alertas-charola/hoy
     * Obtener alertas del día actual
     */
    public function hoy(): JsonResponse
    {
        try {
            $result = $this->alertService->getTodayAlerts();

            return response()->json($result, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener las alertas del día',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
