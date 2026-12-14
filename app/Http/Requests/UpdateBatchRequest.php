<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Num_Lote' => 'sometimes|required|string|max:20',
            'Fecha_Caducidad' => 'sometimes|required|date|after:today'
        ];
    }

    public function messages(): array
    {
        return [
            'Num_Lote.max' => 'El número de lote no puede exceder 20 caracteres',
            'Fecha_Caducidad.after' => 'La fecha de caducidad debe ser posterior a hoy'
        ];
    }
}
