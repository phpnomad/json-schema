<?php

namespace PHPNomad\JsonSchema\Tests;

use PHPNomad\JsonSchema\ValidationFailure;
use PHPUnit\Framework\TestCase;

final class ValidationFailureTest extends TestCase
{
    public function testExposesFieldsAsReadonlyProperties(): void
    {
        $failure = new ValidationFailure(
            path: 'programs.gold.incentiveType',
            message: 'Required property missing.',
            keyword: 'required',
        );

        $this->assertSame('programs.gold.incentiveType', $failure->path);
        $this->assertSame('Required property missing.', $failure->message);
        $this->assertSame('required', $failure->keyword);
    }
}
