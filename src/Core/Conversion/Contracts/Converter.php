<?php

declare(strict_types=1);

namespace AmritkDevPhp\Core\Conversion\Contracts;

use AmritkDevPhp\Core\Conversion\CoerceState;
use AmritkDevPhp\Core\Conversion\DumpState;

/**
 * @internal
 */
interface Converter
{
    /**
     * @internal
     */
    public function coerce(mixed $value, CoerceState $state): mixed;

    /**
     * @internal
     */
    public function dump(mixed $value, DumpState $state): mixed;
}
