<?php

declare(strict_types=1);

namespace ScalarBw0gpDevTypescriptTest\Core\Conversion;

use ScalarBw0gpDevTypescriptTest\Core\Conversion\Concerns\ArrayOf;
use ScalarBw0gpDevTypescriptTest\Core\Conversion\Contracts\Converter;

/**
 * @internal
 */
final class MapOf implements Converter
{
    use ArrayOf;
}
