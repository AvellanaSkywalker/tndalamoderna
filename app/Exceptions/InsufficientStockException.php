<?php

namespace App\Exceptions;

use Exception;

class InsufficientStockException extends Exception
{
    public function __construct(
        public readonly string $productName,
        public readonly int $available,
        public readonly int $requested
    ) {
        parent::__construct(
            "Stock insuficiente para '{$productName}'. Disponible: {$available}, Solicitado: {$requested}"
        );
    }
}
