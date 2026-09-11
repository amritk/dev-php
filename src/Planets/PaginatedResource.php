<?php

declare(strict_types=1);

namespace ScalarBw0gpDevTypescriptTest\Planets;

use ScalarBw0gpDevTypescriptTest\Core\Attributes\Optional;
use ScalarBw0gpDevTypescriptTest\Core\Concerns\SdkModel;
use ScalarBw0gpDevTypescriptTest\Core\Contracts\BaseModel;
use ScalarBw0gpDevTypescriptTest\Planets\PaginatedResource\Meta;

/**
 * A paginated resource.
 *
 * @phpstan-import-type MetaShape from \ScalarBw0gpDevTypescriptTest\Planets\PaginatedResource\Meta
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
