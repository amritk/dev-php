<?php

declare(strict_types=1);

namespace AmritkDevPhp\Core\Conversion;

use AmritkDevPhp\Core\Conversion\Concerns\ArrayOf;
use AmritkDevPhp\Core\Conversion\Contracts\Converter;

/**
 * @internal
 */
final class MapOf implements Converter
{
    use ArrayOf;
}
