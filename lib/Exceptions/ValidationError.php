<?php

namespace PHPNomad\JsonSchema\Exceptions;

use Exception;
use PHPNomad\JsonSchema\ValidationFailure;
use Throwable;

final class ValidationError extends Exception
{
    /**
     * @param ValidationFailure[] $failures
     */
    public function __construct(
        public readonly array $failures,
        string $message = 'JSON Schema validation failed.',
        int $code = 0,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }
}
