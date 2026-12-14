<?php

namespace App\Exceptions;

use Exception;

class InsufficientPaymentException extends Exception
{
    public function __construct(
        public readonly float $total,
        public readonly float $payment
    ) {
        parent::__construct(
            "Pago insuficiente. Total: \${$total}, Pago: \${$payment}"
        );
    }
}
