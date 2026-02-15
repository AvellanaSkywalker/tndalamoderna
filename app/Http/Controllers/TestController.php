<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TestController extends Controller
{
    /**
     * GET - Obtener datos de prueba
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'GET request exitoso',
            'data' => [
                'items' => [
                    ['id' => 1, 'name' => 'Item 1', 'status' => 'active'],
                    ['id' => 2, 'name' => 'Item 2', 'status' => 'active'],
                    ['id' => 3, 'name' => 'Item 3', 'status' => 'inactive'],
                ]
            ],
            'timestamp' => now()->toIso8601String()
        ], 200);
    }

    /**
     * POST - Crear nuevo recurso
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->all();
        
        return response()->json([
            'success' => true,
            'message' => 'POST request exitoso - Recurso creado',
            'data' => [
                'id' => rand(4, 100),
                'received' => $data,
                'created_at' => now()->toIso8601String()
            ]
        ], 201);
    }

    /**
     * PUT - Actualizar recurso existente
     */
    public function update(Request $request, $id): JsonResponse
    {
        $data = $request->all();
        
        return response()->json([
            'success' => true,
            'message' => "PUT request exitoso - Recurso {$id} actualizado",
            'data' => [
                'id' => $id,
                'updated_fields' => $data,
                'updated_at' => now()->toIso8601String()
            ]
        ], 200);
    }

    /**
     * DELETE - Eliminar recurso
     */
    public function destroy($id): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => "DELETE request exitoso - Recurso {$id} eliminado",
            'data' => [
                'id' => $id,
                'deleted_at' => now()->toIso8601String()
            ]
        ], 200);
    }

    /**
     * GET - Obtener un recurso específico
     */
    public function show($id): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'GET request exitoso - Recurso individual',
            'data' => [
                'id' => $id,
                'name' => "Item {$id}",
                'status' => 'active',
                'description' => 'Este es un recurso de prueba',
                'created_at' => now()->subDays(rand(1, 30))->toIso8601String()
            ]
        ], 200);
    }
}
