<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Nombre' => 'sometimes|required|string|max:30',
            'Apellido_Paterno' => 'sometimes|required|string|max:30',
            'Apellido_Materno' => 'sometimes|required|string|max:30',
            'Numero_Telefono' => 'sometimes|required|string|size:10|regex:/^[0-9]{10}$/',
            'Cliente_Activo' => 'sometimes|required|boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'Numero_Telefono.size' => 'El número de teléfono debe tener 10 dígitos',
            'Numero_Telefono.regex' => 'El número de teléfono solo puede contener dígitos'
        ];
    }
}
