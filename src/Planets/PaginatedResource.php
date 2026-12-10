<?php

declare(strict_types=1);

namespace ScalarBw0gpDevPythonPypiTest\Planets;

use ScalarBw0gpDevPythonPypiTest\Core\Attributes\Optional;
use ScalarBw0gpDevPythonPypiTest\Core\Concerns\SdkModel;
use ScalarBw0gpDevPythonPypiTest\Core\Contracts\BaseModel;
use ScalarBw0gpDevPythonPypiTest\Planets\PaginatedResource\Meta;

/**
 * A paginated resource.
 *
 * @phpstan-import-type MetaShape from \ScalarBw0gpDevPythonPypiTest\Planets\PaginatedResource\Meta
 *
 * @phpstan-type PaginatedResourceShape = array{meta?: null|Meta|MetaShape}
 */
final class PaginatedResource implements BaseModel
{
    /** @use SdkModel<PaginatedResourceShape> */
    use SdkModel;

    #[Optional]
    public ?Meta $meta;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Meta|MetaShape|null $meta
     */
    public static function with(Meta|array|null $meta = null): self
    {
        $self = new self();

        null !== $meta && ($self['meta'] = $meta);

        return $self;
    }

    /**
     * @param Meta|MetaShape $meta
     */
    public function withMeta(Meta|array $meta): self
    {
        $self = clone $this;
        $self['meta'] = $meta;

        return $self;
    }
}
