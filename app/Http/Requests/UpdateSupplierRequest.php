<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Nombre_Proveedor' => 'sometimes|required|string|max:50',
            'Descripcion_Proveedor' => 'sometimes|nullable|string|max:100',
            'Telefono_Proveedor' => 'sometimes|required|string|min:10|max:15|regex:/^[0-9]+$/',
            'Calle' => 'sometimes|required|string|max:50',
            'Numero_Calle' => 'sometimes|required|string|max:10',
            'Codigo_Postal' => 'sometimes|required|integer|min:1000|max:99999',
            'Ciudad_Delegacion' => 'sometimes|required|string|max:40',
            'Proveedor_Activo' => 'sometimes|required|boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'Telefono_Proveedor.min' => 'El teléfono debe tener al menos 10 dígitos',
            'Telefono_Proveedor.regex' => 'El teléfono solo puede contener números',
            'Codigo_Postal.min' => 'El código postal debe ser mayor a 1000',
            'Codigo_Postal.max' => 'El código postal debe ser menor a 99999'
        ];
    }
}
