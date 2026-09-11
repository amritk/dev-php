<?php

declare(strict_types=1);

namespace ScalarBw0gpDevTypescriptTest\Core\Conversion\Contracts;

use ScalarBw0gpDevTypescriptTest\Core\Conversion\CoerceState;
use ScalarBw0gpDevTypescriptTest\Core\Conversion\DumpState;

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
