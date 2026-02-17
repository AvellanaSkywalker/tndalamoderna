<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Nombre' => 'required|string|max:30',
            'Apellido_Paterno' => 'required|string|max:30',
            'Apellido_Materno' => 'required|string|max:30',
            'Numero_Telefono' => 'required|string|size:10|regex:/^[0-9]{10}$/',
            'Cliente_Activo' => 'required|boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'Nombre.required' => 'El nombre es requerido',
            'Apellido_Paterno.required' => 'El apellido paterno es requerido',
            'Apellido_Materno.required' => 'El apellido materno es requerido',
            'Numero_Telefono.required' => 'El número de teléfono es requerido',
            'Numero_Telefono.size' => 'El número de teléfono debe tener 10 dígitos',
            'Numero_Telefono.regex' => 'El número de teléfono solo puede contener dígitos',
            'Cliente_Activo.required' => 'Debe especificar si el cliente está activo'
        ];
    }
}
