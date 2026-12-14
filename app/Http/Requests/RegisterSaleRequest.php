<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\DTOs\SaleData;

class RegisterSaleRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ID_Cliente' => 'required|integer|exists:Clientes_Cat,ID_Cliente',
            'Total' => 'required|numeric|min:0',
            'Pago' => 'required|numeric|min:0',
            'Cambio' => 'required|numeric|min:0',
            'Detalles' => 'required|array|min:1',
            'Detalles.*.ID_Producto' => 'required|integer|exists:Productos_Cat,ID_Producto',
            'Detalles.*.Cantidad' => 'required|integer|min:1',
            'Detalles.*.Precio_Unitario' => 'required|numeric|min:0',
            'Detalles.*.Subtotal' => 'required|numeric|min:0',
            'Detalles.*.Descuento' => 'nullable|numeric|min:0'
        ];
    }

    public function messages(): array
    {
        return [
            'ID_Cliente.required' => 'El cliente es obligatorio',
            'ID_Cliente.exists' => 'El cliente seleccionado no existe',
            'Total.required' => 'El total es obligatorio',
            'Total.min' => 'El total debe ser mayor o igual a 0',
            'Pago.required' => 'El pago es obligatorio',
            'Pago.min' => 'El pago debe ser mayor o igual a 0',
            'Detalles.required' => 'Debe incluir al menos un producto',
            'Detalles.*.ID_Producto.required' => 'El producto es obligatorio',
            'Detalles.*.ID_Producto.exists' => 'El producto seleccionado no existe',
            'Detalles.*.Cantidad.required' => 'La cantidad es obligatoria',
            'Detalles.*.Cantidad.min' => 'La cantidad debe ser al menos 1'
        ];
    }


    public function toDTO(): SaleData
    {
        return SaleData::fromRequest($this->validated());
    }
}
