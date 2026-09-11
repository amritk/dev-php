<?php

declare(strict_types=1);

namespace ScalarBw0gpDevTypescriptTest\Core\Conversion;

use ScalarBw0gpDevTypescriptTest\Core\Conversion\Concerns\ArrayOf;
use ScalarBw0gpDevTypescriptTest\Core\Conversion\Contracts\Converter;

/**
 * @internal
 */
final class ListOf implements Converter
{
    use ArrayOf;

    // @phpstan-ignore-next-line missingType.iterableValue
    private function empty(): array|object
    {
        return [];
    }
}
