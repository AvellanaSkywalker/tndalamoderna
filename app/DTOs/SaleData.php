<?php

namespace App\DTOs;

class SaleData
{
    public function __construct(
        public readonly int $customerId,
        public readonly float $total,
        public readonly float $payment,
        public readonly float $change,
        public readonly array $details // array de DetailData
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            customerId: $data['ID_Cliente'],
            total: $data['Total'],
            payment: $data['Pago'],
            change: $data['Cambio'],
            details: array_map(
                fn($detail) => DetailData::fromArray($detail),
                $data['Detalles']
            )
        );
    }
}

class DetailData
{
    public function __construct(
        public readonly int $productId,
        public readonly int $quantity,
        public readonly float $unitPrice,
        public readonly float $subtotal,
        public readonly float $discount
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            productId: $data['ID_Producto'],
            quantity: $data['Cantidad'],
            unitPrice: $data['Precio_Unitario'],
            subtotal: $data['Subtotal'],
            discount: $data['Descuento'] ?? 0
        );
    }
}
