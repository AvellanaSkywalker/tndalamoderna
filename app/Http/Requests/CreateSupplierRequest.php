<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Nombre_Proveedor' => 'required|string|max:50',
            'Descripcion_Proveedor' => 'nullable|string|max:100',
            'Telefono_Proveedor' => 'required|string|min:10|max:15|regex:/^[0-9]+$/',
            'Calle' => 'required|string|max:50',
            'Numero_Calle' => 'required|string|max:10',
            'Codigo_Postal' => 'required|integer|min:1000|max:99999',
            'Ciudad_Delegacion' => 'required|string|max:40',
            'Proveedor_Activo' => 'required|boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'Nombre_Proveedor.required' => 'El nombre del proveedor es requerido',
            'Telefono_Proveedor.required' => 'El teléfono es requerido',
            'Telefono_Proveedor.min' => 'El teléfono debe tener al menos 10 dígitos',
            'Telefono_Proveedor.regex' => 'El teléfono solo puede contener números',
            'Codigo_Postal.min' => 'El código postal debe ser mayor a 1000',
            'Codigo_Postal.max' => 'El código postal debe ser menor a 99999',
            'Calle.required' => 'La calle es requerida',
            'Ciudad_Delegacion.required' => 'La ciudad/delegación es requerida'
        ];
    }
}
