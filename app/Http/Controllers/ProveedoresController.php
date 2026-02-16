<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class ProveedorController extends Controller
{
    /**
     * Mostrar un proveedor por id
     */
    public function show(int $id): JsonResponse
    {
        $proveedor = Proveedor::find($id);

        if (! $proveedor) {
            return response()->json(['message' => 'Proveedor no encontrado.'], 404);
        }

        return response()->json($proveedor, 200);
    }

    /**
     * Crear un nuevo proveedor
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'Nombre_Proveedor'      => 'required|string|max:50',
            'Descripcion_Proveedor' => 'nullable|string|max:200',
            'Telefono_Proveedor'    => 'nullable|string|max:20',
            'Calle'                 => 'nullable|string|max:50',
            'Numero_Calle'          => 'nullable|string|max:10',
            'Codigo_Postal'         => 'nullable|string|max:10',
            'Ciudad_Delegacion'     => 'nullable|string|max:40',
            'Proveedor_Activo'      => 'nullable|boolean',
        ]);

        // Default values
        $data['Proveedor_Activo'] = $data['Proveedor_Activo'] ?? true;

        DB::beginTransaction();
        try {
            $proveedor = Proveedor::create($data);
            DB::commit();

            return response()->json([
                'message' => 'Proveedor creado correctamente.',
                'data' => $proveedor
            ], 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error al crear proveedor.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar un proveedor existente
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $proveedor = Proveedor::find($id);

        if (! $proveedor) {
            return response()->json(['message' => 'Proveedor no encontrado.'], 404);
        }

        $data = $request->validate([
            'Nombre_Proveedor'      => 'sometimes|required|string|max:50',
            'Descripcion_Proveedor' => 'sometimes|nullable|string|max:200',
            'Telefono_Proveedor'    => 'sometimes|nullable|string|max:20',
            'Calle'                 => 'sometimes|nullable|string|max:50',
            'Numero_Calle'          => 'sometimes|nullable|string|max:10',
            'Codigo_Postal'         => 'sometimes|nullable|string|max:10',
            'Ciudad_Delegacion'     => 'sometimes|nullable|string|max:40',
            'Proveedor_Activo'      => 'sometimes|boolean',
        ]);

        DB::beginTransaction();
        try {
            $proveedor->update($data);
            DB::commit();

            return response()->json([
                'message' => 'Proveedor actualizado correctamente.',
                'data' => $proveedor->fresh()
            ], 200);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error al actualizar proveedor.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}