<?php

namespace App\Exceptions;

class TenantMismatchException extends DomainException
{
    public function __construct(string $message = 'You are not allowed to access this resource.')
    {
        parent::__construct($message, 'TENANT_MISMATCH', 403);
    }
}
