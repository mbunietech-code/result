<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Base for business-rule violations that map to a clean API error (code + status).
 */
class DomainException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly string $errorCode = 'STATE_CONFLICT',
        public readonly int $status = 409,
        public readonly ?array $context = null,
    ) {
        parent::__construct($message);
    }
}
