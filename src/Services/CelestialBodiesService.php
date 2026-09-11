<?php

declare(strict_types=1);

namespace ScalarBw0gpDevTypescriptTest\Services;

use ScalarBw0gpDevTypescriptTest\Authentication\User;
use ScalarBw0gpDevTypescriptTest\CelestialBodies\CelestialBodyCreateParams\Atmosphere;
use ScalarBw0gpDevTypescriptTest\CelestialBodies\CelestialBodyCreateParams\Orbit;
use ScalarBw0gpDevTypescriptTest\CelestialBodies\CelestialBodyCreateParams\PhysicalProperties;
use ScalarBw0gpDevTypescriptTest\CelestialBodies\CelestialBodyCreateParams\Type;
use ScalarBw0gpDevTypescriptTest\Client;
use ScalarBw0gpDevTypescriptTest\Core\Exceptions\APIException;
use ScalarBw0gpDevTypescriptTest\Core\Util;
use ScalarBw0gpDevTypescriptTest\Planets\Planet;
use ScalarBw0gpDevTypescriptTest\Planets\Satellite;
use ScalarBw0gpDevTypescriptTest\RequestOptions;
use ScalarBw0gpDevTypescriptTest\ServiceContracts\CelestialBodiesContract;

/**
 * Celestial bodies are the planets and satellites in the Scalar Galaxy.
 *
 * @phpstan-import-type AtmosphereShape from \ScalarBw0gpDevTypescriptTest\CelestialBodies\CelestialBodyCreateParams\Atmosphere
 * @phpstan-import-type UserShape from \ScalarBw0gpDevTypescriptTest\Authentication\User
 * @phpstan-import-type PhysicalPropertiesShape from \ScalarBw0gpDevTypescriptTest\CelestialBodies\CelestialBodyCreateParams\PhysicalProperties
 * @phpstan-import-type SatelliteShape from \ScalarBw0gpDevTypescriptTest\Planets\Satellite
 * @phpstan-import-type OrbitShape from \ScalarBw0gpDevTypescriptTest\CelestialBodies\CelestialBodyCreateParams\Orbit
 * @phpstan-import-type RequestOpts from \ScalarBw0gpDevTypescriptTest\RequestOptions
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
     * @param Type|value-of<Type> $type
     * @param list<Atmosphere|AtmosphereShape> $atmosphere Atmospheric composition
     * @param User|UserShape $creator A user
     * @param string $failureCallbackURL URL which gets invoked upon a failed operation
     * @param float $habitabilityIndex A score from 0 to 1 indicating potential habitability
     * @param PhysicalProperties|PhysicalPropertiesShape $physicalProperties
     * @param list<Satellite|SatelliteShape> $satellites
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
        User|array|null $creator = null,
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
