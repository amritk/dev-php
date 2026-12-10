<?php

declare(strict_types=1);

namespace ScalarBw0gpDevPythonPypiTest\Planets;

use ScalarBw0gpDevPythonPypiTest\Core\Attributes\Optional;
use ScalarBw0gpDevPythonPypiTest\Core\Attributes\Required;
use ScalarBw0gpDevPythonPypiTest\Core\Concerns\SdkModel;
use ScalarBw0gpDevPythonPypiTest\Core\Contracts\BaseModel;
use ScalarBw0gpDevPythonPypiTest\Planets\SatelliteParam\Orbit;
use ScalarBw0gpDevPythonPypiTest\Planets\SatelliteParam\Type;

/**
 * Every satellite in the Scalar Galaxy.
 *
 * @phpstan-import-type OrbitShape from \ScalarBw0gpDevPythonPypiTest\Planets\SatelliteParam\Orbit
 *
 * @phpstan-type SatelliteParamShape = array{
 *   name: string,
 *   type: Type|value-of<Type>,
 *   description?: string|null,
 *   diameter?: float|null,
 *   orbit?: null|Orbit|OrbitShape,
 * }
 */
final class SatelliteParam implements BaseModel
{
    /** @use SdkModel<SatelliteParamShape> */
    use SdkModel;

    #[Required]
    public string $name;

    /** @var value-of<Type> $type */
    #[Required(enum: Type::class)]
    public string $type;

    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * Diameter in kilometers.
     */
    #[Optional]
    public ?float $diameter;

    #[Optional]
    public ?Orbit $orbit;

    /**
     * `new SatelliteParam()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SatelliteParam::with(name: ..., type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SatelliteParam)->withName(...)->withType(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Type|value-of<Type> $type
     * @param Orbit|OrbitShape|null $orbit
     */
    public static function with(
        string $name,
        Type|string $type,
        ?string $description = null,
        ?float $diameter = null,
        Orbit|array|null $orbit = null,
    ): self {
        $self = new self();

        $self['name'] = $name;
        $self['type'] = $type;

        null !== $description && ($self['description'] = $description);
        null !== $diameter && ($self['diameter'] = $diameter);
        null !== $orbit && ($self['orbit'] = $orbit);

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * Diameter in kilometers.
     */
    public function withDiameter(float $diameter): self
    {
        $self = clone $this;
        $self['diameter'] = $diameter;

        return $self;
    }

    /**
     * @param Orbit|OrbitShape $orbit
     */
    public function withOrbit(Orbit|array $orbit): self
    {
        $self = clone $this;
        $self['orbit'] = $orbit;

        return $self;
    }
}
