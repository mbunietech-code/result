<?php

namespace App\Exceptions;

class PaymentRequiredException extends DomainException
{
    public function __construct(string $serviceCode, ?array $context = null)
    {
        parent::__construct(
            "This service requires payment: {$serviceCode}.",
            'PAYMENT_REQUIRED',
            403,
            $context,
        );
    }
}
