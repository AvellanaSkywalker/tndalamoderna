<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    /**
     * VER todos los productos o uno en específico llamdndo al SP
     */
    public function index(Request $request): JsonResponse
    {
        $id = $request->query('id');
        
        // Llamada al procedimiento con la acción 'ver'
        $products = DB::select('EXEC sp_gestion_inventario @accion = ?, @id_prod = ?', ['ver', $id]);

        return response()->json($products, 200);
    }

    /**
     * AGREGAR producto y crear lote si no existe
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nombre'    => 'required|string|max:50',
            'desc'      => 'required|string|max:50',
            'id_prov'   => 'required|integer',
            'p_compra'  => 'required|numeric',
            'p_venta'   => 'required|numeric',
            'cant'      => 'required|integer',
            'num_lote'  => 'required|string|max:20',
            'caducidad' => 'required|date',
        ]);

        //  acción 'agregar'
        DB::statement('EXEC sp_gestion_inventario 
            @accion = ?, @nombre = ?, @desc = ?, @id_prov = ?, 
            @p_compra = ?, @p_venta = ?, @cant = ?, @num_lote = ?, @caducidad = ?', 
            [
                'agregar', 
                $request->nombre, 
                $request->desc, 
                $request->id_prov, 
                $request->p_compra, 
                $request->p_venta, 
                $request->cant, 
                $request->num_lote, 
                $request->caducidad
            ]
        );

        return response()->json(['message' => 'producto y lote procesados correctamente'], 201);
    }

    /**
     * ACTUALIZAR los datos de un producto existente
     */
    public function update(Request $request, $id): JsonResponse
    {
        //acción 'actualizar'
        DB::statement('EXEC sp_gestion_inventario 
            @accion = ?, @id_prod = ?, @nombre = ?, @desc = ?, 
            @p_compra = ?, @p_venta = ?, @cant = ?', 
            [
                'actualizar', 
                $id, 
                $request->nombre, 
                $request->desc, 
                $request->p_compra, 
                $request->p_venta, 
                $request->cant
            ]
        );

        return response()->json(['message' => 'Producto actualizado correctamente'], 200);
    }

    /**
     * ELIMINAR un producto 
     */
    public function destroy($id): JsonResponse
    {
        // Ejecuta el procedimiento con la acción 'eliminar'
        DB::statement('EXEC sp_gestion_inventario @accion = ?, @id_prod = ?', ['eliminar', $id]);

        return response()->json(['message' => 'Producto eliminado correctamente'], 200);
    }
}