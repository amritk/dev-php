<?php

declare(strict_types=1);

namespace AmritkDevPhp\Authentication;

use AmritkDevPhp\Core\Attributes\Optional;
use AmritkDevPhp\Core\Concerns\SdkModel;
use AmritkDevPhp\Core\Contracts\BaseModel;

/**
 * A user.
 *
 * @phpstan-type UserParamShape = array{name?: string|null}
 */
final class UserParam implements BaseModel
{
    /** @use SdkModel<UserParamShape> */
    use SdkModel;

    #[Optional]
    public ?string $name;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?string $name = null): self
    {
        $self = new self();

        null !== $name && ($self['name'] = $name);

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}
