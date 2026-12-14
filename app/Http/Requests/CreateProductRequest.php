<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:50',
            'desc' => 'required|string|max:200',
            'id_prov' => 'required|integer|exists:Proveedores_Cat,ID_Proveedor',
            'p_compra' => 'required|numeric|min:0',
            'p_venta' => 'required|numeric|min:0|gt:p_compra',
            'cant' => 'required|integer|min:1',
            'num_lote' => 'nullable|string|max:20',
            'caducidad' => 'nullable|date|after:today',
            'stock_minimo' => 'nullable|integer|min:0',
            'categoria' => 'nullable|string|max:50'
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del producto es requerido',
            'desc.required' => 'La descripción es requerida',
            'id_prov.required' => 'El proveedor es requerido',
            'id_prov.exists' => 'El proveedor seleccionado no existe',
            'p_venta.gt' => 'El precio de venta debe ser mayor al precio de compra',
            'caducidad.after' => 'La fecha de caducidad debe ser futura',
            'cant.min' => 'La cantidad mínima es 1'
        ];
    }
}
