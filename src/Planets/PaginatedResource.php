<?php

declare(strict_types=1);

namespace AmritkDevPhp\Planets;

use AmritkDevPhp\Core\Attributes\Optional;
use AmritkDevPhp\Core\Concerns\SdkModel;
use AmritkDevPhp\Core\Contracts\BaseModel;
use AmritkDevPhp\Planets\PaginatedResource\Meta;

/**
 * A paginated resource.
 *
 * @phpstan-import-type MetaShape from \AmritkDevPhp\Planets\PaginatedResource\Meta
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
