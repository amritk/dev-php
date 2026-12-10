<?php

declare(strict_types=1);

namespace AmritkDevPhp\ServiceContracts;

use AmritkDevPhp\Authentication\UserParam;
use AmritkDevPhp\CelestialBodies\CelestialBodyCreateParams\Atmosphere;
use AmritkDevPhp\CelestialBodies\CelestialBodyCreateParams\Orbit;
use AmritkDevPhp\CelestialBodies\CelestialBodyCreateParams\PhysicalProperties;
use AmritkDevPhp\CelestialBodies\CelestialBodyCreateParams\Type;
use AmritkDevPhp\Core\Exceptions\APIException;
use AmritkDevPhp\Planets\Planet;
use AmritkDevPhp\Planets\Satellite;
use AmritkDevPhp\Planets\SatelliteParam;
use AmritkDevPhp\RequestOptions;

/**
 * @phpstan-import-type AtmosphereShape from \AmritkDevPhp\CelestialBodies\CelestialBodyCreateParams\Atmosphere
 * @phpstan-import-type UserParamShape from \AmritkDevPhp\Authentication\UserParam
 * @phpstan-import-type PhysicalPropertiesShape from \AmritkDevPhp\CelestialBodies\CelestialBodyCreateParams\PhysicalProperties
 * @phpstan-import-type SatelliteParamShape from \AmritkDevPhp\Planets\SatelliteParam
 * @phpstan-import-type OrbitShape from \AmritkDevPhp\CelestialBodies\CelestialBodyCreateParams\Orbit
 * @phpstan-import-type RequestOpts from \AmritkDevPhp\RequestOptions
 */
interface CelestialBodiesContract
{
    /**
     * @api
     *
     * @param Type|value-of<Type> $type one of `planet`, `terrestrial`, `gas_giant`, `ice_giant`, `dwarf`, `super_earth`, `satellite`, `moon`, `asteroid` or `comet`
     * @param list<Atmosphere|AtmosphereShape> $atmosphere Atmospheric composition
     * @param UserParam|UserParamShape $creator A user
     * @param string $failureCallbackURL URL which gets invoked upon a failed operation
     * @param float $habitabilityIndex A score from 0 to 1 indicating potential habitability
     * @param PhysicalProperties|PhysicalPropertiesShape $physicalProperties
     * @param list<SatelliteParam|SatelliteParamShape> $satellites
     * @param string $successCallbackURL URL which gets invoked upon a successful operation
     * @param list<string> $tags
     * @param float $diameter Diameter in kilometers
     * @param Orbit|OrbitShape $orbit
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        Type|string $type,
        ?array $atmosphere = null,
        UserParam|array|null $creator = null,
        ?string $description = null,
        ?\DateTimeInterface $discoveredAt = null,
        ?string $failureCallbackURL = null,
        ?float $habitabilityIndex = null,
        ?string $image = null,
        PhysicalProperties|array|null $physicalProperties = null,
        ?array $satellites = null,
        ?string $successCallbackURL = null,
        ?array $tags = null,
        ?float $diameter = null,
        Orbit|array|null $orbit = null,
        RequestOptions|array|null $requestOptions = null,
    ): Planet|Satellite;
}
