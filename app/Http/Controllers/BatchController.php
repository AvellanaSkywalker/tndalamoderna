<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BatchController extends Controller
{
    /**
     *Registrar un nuevo lote en el sistema
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'Num_Lote'        => 'required|string|max:20',
            'Fecha_Caducidad' => 'required|date',
        ]);

        $batch = Batch::create($data);

        return response()->json([
            'message' => 'Lote agregado exitosamente',
            'data' => $batch
        ], 201);
    }

    /**
     * Modificar los datos de un lote existente
     */
    public function update(Request $request, $id): JsonResponse
    {
        $batch = Batch::find($id);

        if (!$batch) {
            return response()->json(['message' => 'Lote no encontrado'], 404);
        }

        $data = $request->validate([
            'Num_Lote'        => 'sometimes|required|string|max:20',
            'Fecha_Caducidad' => 'sometimes|required|date',
        ]);

        $batch->update($data);

        return response()->json([
            'message' => 'Lote actualizado exitosamente',
            'data' => $batch
        ], 200);
    }
}