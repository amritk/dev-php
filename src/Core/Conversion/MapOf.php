<?php

declare(strict_types=1);

namespace ScalarBw0gpDevPythonPypiTest\Core\Conversion;

use ScalarBw0gpDevPythonPypiTest\Core\Conversion\Concerns\ArrayOf;
use ScalarBw0gpDevPythonPypiTest\Core\Conversion\Contracts\Converter;

/**
 * @internal
 */
final class MapOf implements Converter
{
    use ArrayOf;
}
