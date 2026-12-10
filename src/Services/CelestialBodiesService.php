<?php

declare(strict_types=1);

namespace ScalarBw0gpDevPythonPypiTest\Services;

use ScalarBw0gpDevPythonPypiTest\Authentication\UserParam;
use ScalarBw0gpDevPythonPypiTest\CelestialBodies\CelestialBodyCreateParams\Atmosphere;
use ScalarBw0gpDevPythonPypiTest\CelestialBodies\CelestialBodyCreateParams\Orbit;
use ScalarBw0gpDevPythonPypiTest\CelestialBodies\CelestialBodyCreateParams\PhysicalProperties;
use ScalarBw0gpDevPythonPypiTest\CelestialBodies\CelestialBodyCreateParams\Type;
use ScalarBw0gpDevPythonPypiTest\Client;
use ScalarBw0gpDevPythonPypiTest\Core\Exceptions\APIException;
use ScalarBw0gpDevPythonPypiTest\Core\Util;
use ScalarBw0gpDevPythonPypiTest\Planets\Planet;
use ScalarBw0gpDevPythonPypiTest\Planets\Satellite;
use ScalarBw0gpDevPythonPypiTest\Planets\SatelliteParam;
use ScalarBw0gpDevPythonPypiTest\RequestOptions;
use ScalarBw0gpDevPythonPypiTest\ServiceContracts\CelestialBodiesContract;

/**
 * Celestial bodies are the planets and satellites in the Scalar Galaxy.
 *
 * @phpstan-import-type AtmosphereShape from \ScalarBw0gpDevPythonPypiTest\CelestialBodies\CelestialBodyCreateParams\Atmosphere
 * @phpstan-import-type UserParamShape from \ScalarBw0gpDevPythonPypiTest\Authentication\UserParam
 * @phpstan-import-type PhysicalPropertiesShape from \ScalarBw0gpDevPythonPypiTest\CelestialBodies\CelestialBodyCreateParams\PhysicalProperties
 * @phpstan-import-type SatelliteParamShape from \ScalarBw0gpDevPythonPypiTest\Planets\SatelliteParam
 * @phpstan-import-type OrbitShape from \ScalarBw0gpDevPythonPypiTest\CelestialBodies\CelestialBodyCreateParams\Orbit
 * @phpstan-import-type RequestOpts from \ScalarBw0gpDevPythonPypiTest\RequestOptions
 */
final class CelestialBodiesService implements CelestialBodiesContract
{
    /**
     * @api
     */
    public CelestialBodiesRawService $raw;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new CelestialBodiesRawService($client);
    }

    /**
     * @api
     *
     * Create a celestial body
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
    ): Planet|Satellite {
        $params = Util::removeNulls([
            'name' => $name,
            'type' => $type,
            'atmosphere' => $atmosphere,
            'creator' => $creator,
            'description' => $description,
            'discoveredAt' => $discoveredAt,
            'failureCallbackURL' => $failureCallbackURL,
            'habitabilityIndex' => $habitabilityIndex,
            'image' => $image,
            'physicalProperties' => $physicalProperties,
            'satellites' => $satellites,
            'successCallbackURL' => $successCallbackURL,
            'tags' => $tags,
            'diameter' => $diameter,
            'orbit' => $orbit,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }
}
