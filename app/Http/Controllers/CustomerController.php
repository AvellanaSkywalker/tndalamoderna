<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CustomerController extends Controller
{
    /**
     * AGREGAR: Crear un nuevo cliente
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'Nombre'           => 'required|string|max:30',
            'Apellido_Paterno' => 'required|string|max:30',
            'Apellido_Materno' => 'required|string|max:30',
            'Numero_Telefono'  => 'required|string|max:10',
            'Cliente_Activo'   => 'required|boolean',
        ]);

        $customer = Customer::create($data);

        return response()->json([
            'message' => 'Cliente agregado exitosamente',
            'data' => $customer
        ], 201);
    }

    /**
     * MODIFICAR: Actualizar un cliente existente
     */
    public function update(Request $request, $id): JsonResponse
    {
        $customer = Customer::find($id);

        if (!$customer) {
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }

        $data = $request->validate([
            'Nombre'           => 'sometimes|required|string|max:30',
            'Apellido_Paterno' => 'sometimes|required|string|max:30',
            'Apellido_Materno' => 'sometimes|required|string|max:30',
            'Numero_Telefono'  => 'sometimes|required|string|max:10',
            'Cliente_Activo'   => 'sometimes|required|boolean',
        ]);

        $customer->update($data);

        return response()->json([
            'message' => 'Cliente actualizado exitosamente',
            'data' => $customer
        ], 200);
    }

    /**
     * Mostrar un cliente específico
     */
    public function show($id): JsonResponse
    {
        $customer = Customer::find($id);
        return $customer ? response()->json($customer) : response()->json(['message' => 'Cliente no encontrado'], 404);
    }
}