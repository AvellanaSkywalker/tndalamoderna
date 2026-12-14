<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => 'sometimes|required|string|max:50',
            'desc' => 'sometimes|required|string|max:200',
            'id_prov' => 'sometimes|required|integer|exists:Proveedores_Cat,ID_Proveedor',
            'p_compra' => 'sometimes|required|numeric|min:0',
            'p_venta' => 'sometimes|required|numeric|min:0',
            'cant' => 'sometimes|required|integer|min:0',
            'stock_minimo' => 'sometimes|nullable|integer|min:0',
            'categoria' => 'sometimes|nullable|string|max:50'
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del producto es requerido',
            'desc.required' => 'La descripción es requerida',
            'id_prov.exists' => 'El proveedor seleccionado no existe'
        ];
    }
}
