<?php

declare(strict_types=1);

namespace ScalarBw0gpDevPythonPypiTest\Services;

use ScalarBw0gpDevPythonPypiTest\Authentication\UserParam;
use ScalarBw0gpDevPythonPypiTest\CelestialBodies\CelestialBody;
use ScalarBw0gpDevPythonPypiTest\CelestialBodies\CelestialBodyCreateParams;
use ScalarBw0gpDevPythonPypiTest\CelestialBodies\CelestialBodyCreateParams\Atmosphere;
use ScalarBw0gpDevPythonPypiTest\CelestialBodies\CelestialBodyCreateParams\Orbit;
use ScalarBw0gpDevPythonPypiTest\CelestialBodies\CelestialBodyCreateParams\PhysicalProperties;
use ScalarBw0gpDevPythonPypiTest\CelestialBodies\CelestialBodyCreateParams\Type;
use ScalarBw0gpDevPythonPypiTest\Client;
use ScalarBw0gpDevPythonPypiTest\Core\Contracts\BaseResponse;
use ScalarBw0gpDevPythonPypiTest\Core\Exceptions\APIException;
use ScalarBw0gpDevPythonPypiTest\Planets\Planet;
use ScalarBw0gpDevPythonPypiTest\Planets\Satellite;
use ScalarBw0gpDevPythonPypiTest\Planets\SatelliteParam;
use ScalarBw0gpDevPythonPypiTest\RequestOptions;
use ScalarBw0gpDevPythonPypiTest\ServiceContracts\CelestialBodiesRawContract;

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
     *   creator?: UserParam|UserParamShape,
     *   description?: string|null,
     *   discoveredAt?: \DateTimeInterface,
     *   failureCallbackURL?: string,
     *   habitabilityIndex?: float,
     *   image?: string|null,
     *   physicalProperties?: PhysicalProperties|PhysicalPropertiesShape,
     *   satellites?: list<SatelliteParam|SatelliteParamShape>,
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
