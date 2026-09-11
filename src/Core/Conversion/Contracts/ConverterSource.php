<?php

declare(strict_types=1);

namespace ScalarBw0gpDevTypescriptTest\Core\Conversion\Contracts;

/**
 * @internal
 */
interface ConverterSource
{
    public static function converter(): Converter;
}
