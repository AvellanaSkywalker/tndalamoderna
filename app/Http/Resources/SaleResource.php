<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SaleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ID_Venta' => $this->ID_Venta,
            'ID_Cliente' => $this->ID_Cliente,
            'Total' => $this->Total,
            'Pago' => $this->Pago,
            'Cambio' => $this->Cambio,
            'Fecha_y_Hora_Venta' => $this->Fecha_y_Hora_Venta,

            // Relaciones
            'customer' => [
                'id' => $this->cliente->ID_Cliente ?? null,
                'nombre' => $this->cliente->Nombre ?? null,
                'apellido_paterno' => $this->cliente->Apellido_Paterno ?? null,
                'apellido_materno' => $this->cliente->Apellido_Materno ?? null,
                'nombre_completo' => $this->when(
                    $this->cliente,
                    fn() => trim("{$this->cliente->Nombre} {$this->cliente->Apellido_Paterno} {$this->cliente->Apellido_Materno}")
                )
            ],

            'details' => $this->when(
                $this->relationLoaded('detalles'),
                fn() => $this->detalles->map(fn($detalle) => [
                    'ID_Detalle' => $detalle->ID_Detalle,
                    'ID_Producto' => $detalle->ID_Producto,
                    'Cantidad' => $detalle->Cantidad,
                    'Precio_Unitario' => $detalle->Precio_Unitario,
                    'Subtotal' => $detalle->Subtotal,
                    'Descuento' => $detalle->Descuento,
                    'producto' => [
                        'nombre' => $detalle->producto->Nombre_Producto ?? null,
                        'codigo_barras' => $detalle->producto->codigo_barras ?? null
                    ]
                ])
            )
        ];
    }
}
