<?php

namespace PHPNomad\JsonSchema\Tests;

use PHPNomad\JsonSchema\Exceptions\ValidationError;
use PHPNomad\JsonSchema\ValidationFailure;
use PHPUnit\Framework\TestCase;

final class ValidationErrorTest extends TestCase
{
    public function testCarriesFailuresCollection(): void
    {
        $failures = [
            new ValidationFailure('a', 'msg a', 'required'),
            new ValidationFailure('b', 'msg b', 'type'),
        ];

        $error = new ValidationError($failures);

        $this->assertCount(2, $error->failures);
        $this->assertSame('a', $error->failures[0]->path);
        $this->assertSame('type', $error->failures[1]->keyword);
    }

    public function testDefaultMessageIsReasonable(): void
    {
        $error = new ValidationError([]);

        $this->assertSame('JSON Schema validation failed.', $error->getMessage());
    }

    public function testCustomMessageOverride(): void
    {
        $error = new ValidationError([], 'Schema mismatch at applying recipe.');

        $this->assertSame('Schema mismatch at applying recipe.', $error->getMessage());
    }
}
