<?php

declare(strict_types=1);

namespace ScalarBw0gpDevTypescriptTest\Services;

use ScalarBw0gpDevTypescriptTest\Authentication\User;
use ScalarBw0gpDevTypescriptTest\CelestialBodies\CelestialBody;
use ScalarBw0gpDevTypescriptTest\CelestialBodies\CelestialBodyCreateParams;
use ScalarBw0gpDevTypescriptTest\CelestialBodies\CelestialBodyCreateParams\Atmosphere;
use ScalarBw0gpDevTypescriptTest\CelestialBodies\CelestialBodyCreateParams\Orbit;
use ScalarBw0gpDevTypescriptTest\CelestialBodies\CelestialBodyCreateParams\PhysicalProperties;
use ScalarBw0gpDevTypescriptTest\CelestialBodies\CelestialBodyCreateParams\Type;
use ScalarBw0gpDevTypescriptTest\Client;
use ScalarBw0gpDevTypescriptTest\Core\Contracts\BaseResponse;
use ScalarBw0gpDevTypescriptTest\Core\Exceptions\APIException;
use ScalarBw0gpDevTypescriptTest\Planets\Planet;
use ScalarBw0gpDevTypescriptTest\Planets\Satellite;
use ScalarBw0gpDevTypescriptTest\RequestOptions;
use ScalarBw0gpDevTypescriptTest\ServiceContracts\CelestialBodiesRawContract;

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
final class CelestialBodiesRawService implements CelestialBodiesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {}

    /**
     * @api
     *
     * Create a celestial body
     *
     * @param array{
     *   name: string,
     *   type: Type|value-of<Type>,
     *   atmosphere?: list<Atmosphere|AtmosphereShape>,
     *   creator?: User|UserShape,
     *   description?: string|null,
     *   discoveredAt?: \DateTimeInterface,
     *   failureCallbackURL?: string,
     *   habitabilityIndex?: float,
     *   image?: string|null,
     *   physicalProperties?: PhysicalProperties|PhysicalPropertiesShape,
     *   satellites?: list<Satellite|SatelliteShape>,
     *   successCallbackURL?: string,
     *   tags?: list<string>,
     *   diameter?: float,
     *   orbit?: Orbit|OrbitShape,
     * }|CelestialBodyCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Planet|Satellite>
     *
     * @throws APIException
     */
    public function create(
        array|CelestialBodyCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CelestialBodyCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'celestial-bodies',
            body: (object) $parsed,
            options: $options,
            convert: CelestialBody::class,
        );
    }
}
