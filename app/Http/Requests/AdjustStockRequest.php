<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdjustStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cantidad' => 'required|integer|not_in:0',
            'motivo' => 'required|string|max:200'
        ];
    }

    public function messages(): array
    {
        return [
            'cantidad.required' => 'La cantidad es requerida',
            'cantidad.not_in' => 'La cantidad debe ser diferente de cero',
            'motivo.required' => 'Debes proporcionar un motivo para el ajuste',
            'motivo.max' => 'El motivo no puede exceder 200 caracteres'
        ];
    }
}
