<?php

declare(strict_types=1);

namespace AmritkDevPhp\Services;

use AmritkDevPhp\Authentication\UserParam;
use AmritkDevPhp\CelestialBodies\CelestialBody;
use AmritkDevPhp\CelestialBodies\CelestialBodyCreateParams;
use AmritkDevPhp\CelestialBodies\CelestialBodyCreateParams\Atmosphere;
use AmritkDevPhp\CelestialBodies\CelestialBodyCreateParams\Orbit;
use AmritkDevPhp\CelestialBodies\CelestialBodyCreateParams\PhysicalProperties;
use AmritkDevPhp\CelestialBodies\CelestialBodyCreateParams\Type;
use AmritkDevPhp\Client;
use AmritkDevPhp\Core\Contracts\BaseResponse;
use AmritkDevPhp\Core\Exceptions\APIException;
use AmritkDevPhp\Planets\Planet;
use AmritkDevPhp\Planets\Satellite;
use AmritkDevPhp\Planets\SatelliteParam;
use AmritkDevPhp\RequestOptions;
use AmritkDevPhp\ServiceContracts\CelestialBodiesRawContract;

/**
 * Celestial bodies are the planets and satellites in the Scalar Galaxy.
 *
 * @phpstan-import-type AtmosphereShape from \AmritkDevPhp\CelestialBodies\CelestialBodyCreateParams\Atmosphere
 * @phpstan-import-type UserParamShape from \AmritkDevPhp\Authentication\UserParam
 * @phpstan-import-type PhysicalPropertiesShape from \AmritkDevPhp\CelestialBodies\CelestialBodyCreateParams\PhysicalProperties
 * @phpstan-import-type SatelliteParamShape from \AmritkDevPhp\Planets\SatelliteParam
 * @phpstan-import-type OrbitShape from \AmritkDevPhp\CelestialBodies\CelestialBodyCreateParams\Orbit
 * @phpstan-import-type RequestOpts from \AmritkDevPhp\RequestOptions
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
