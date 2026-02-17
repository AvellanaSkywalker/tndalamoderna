<?php

namespace App\Http\Controllers;

use App\Models\Supplier; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class SupplierController extends Controller
{
    /**
     * Ver a los proveedores o uno específico
     */
    public function show(int $id): JsonResponse
    {
        $supplier = Supplier::find($id);

        if (!$supplier) {
            return response()->json(['message' => 'Proveedor no encontrado.'], 404);
        }

        return response()->json($supplier, 200);
    }

    /**
     * Agregar un nuevo proveedor
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'Nombre_Proveedor'      => 'required|string|max:50',
            'Descripcion_Proveedor' => 'nullable|string|max:100', 
            'Telefono_Proveedor'    => 'required|string|max:15', 
            'Calle'                 => 'required|string|max:50', 
            'Numero_Calle'          => 'required|string|max:10', 
            'Codigo_Postal'         => 'required|integer',        
            'Ciudad_Delegacion'     => 'required|string|max:40', 
            'Proveedor_Activo'      => 'required|boolean',       
        ]);

        DB::beginTransaction();
        try {
            $supplier = Supplier::create($data);
            DB::commit();

            return response()->json([
                'message' => 'Proveedor creado exitosamente.',
                'data' => $supplier
            ], 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error al agregar proveedor.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar los datos de un proveedor existente
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $supplier = Supplier::find($id);

        if (!$supplier) {
            return response()->json(['message' => 'Proveedor no encontrado.'], 404);
        }

        $data = $request->validate([
            'Nombre_Proveedor'      => 'sometimes|required|string|max:50',
            'Descripcion_Proveedor' => 'sometimes|nullable|string|max:100',
            'Telefono_Proveedor'    => 'sometimes|required|string|max:15',
            'Calle'                 => 'sometimes|required|string|max:50',
            'Numero_Calle'          => 'sometimes|required|string|max:10',
            'Codigo_Postal'         => 'sometimes|required|integer',
            'Ciudad_Delegacion'     => 'sometimes|required|string|max:40',
            'Proveedor_Activo'      => 'sometimes|required|boolean',
        ]);

        DB::beginTransaction();
        try {
            $supplier->update($data);
            DB::commit();

            return response()->json([
                'message' => 'Proveedor actualizado exitosamente.',
                'data' => $supplier->fresh()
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