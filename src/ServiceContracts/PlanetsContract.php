<?php

declare(strict_types=1);

namespace ScalarBw0gpDevPythonPypiTest\ServiceContracts;

use ScalarBw0gpDevPythonPypiTest\Authentication\UserParam;
use ScalarBw0gpDevPythonPypiTest\Core\Exceptions\APIException;
use ScalarBw0gpDevPythonPypiTest\Core\FileParam;
use ScalarBw0gpDevPythonPypiTest\Planets\Planet;
use ScalarBw0gpDevPythonPypiTest\Planets\PlanetCreateParams\Atmosphere;
use ScalarBw0gpDevPythonPypiTest\Planets\PlanetCreateParams\PhysicalProperties;
use ScalarBw0gpDevPythonPypiTest\Planets\PlanetCreateParams\Type;
use ScalarBw0gpDevPythonPypiTest\Planets\PlanetListResponse;
use ScalarBw0gpDevPythonPypiTest\Planets\PlanetUploadImageResponse;
use ScalarBw0gpDevPythonPypiTest\Planets\SatelliteParam;
use ScalarBw0gpDevPythonPypiTest\RequestOptions;

/**
 * @phpstan-import-type AtmosphereShape from \ScalarBw0gpDevPythonPypiTest\Planets\PlanetCreateParams\Atmosphere
 * @phpstan-import-type UserParamShape from \ScalarBw0gpDevPythonPypiTest\Authentication\UserParam
 * @phpstan-import-type PhysicalPropertiesShape from \ScalarBw0gpDevPythonPypiTest\Planets\PlanetCreateParams\PhysicalProperties
 * @phpstan-import-type SatelliteParamShape from \ScalarBw0gpDevPythonPypiTest\Planets\SatelliteParam
 * @phpstan-import-type AtmosphereShape from \ScalarBw0gpDevPythonPypiTest\Planets\PlanetUpdateParams\Atmosphere as AtmosphereShape1
 * @phpstan-import-type PhysicalPropertiesShape from \ScalarBw0gpDevPythonPypiTest\Planets\PlanetUpdateParams\PhysicalProperties as PhysicalPropertiesShape1
 * @phpstan-import-type RequestOpts from \ScalarBw0gpDevPythonPypiTest\RequestOptions
 */
interface PlanetsContract
{
    /**
     * @api
     *
     * @param Type|value-of<Type> $type
     * @param list<Atmosphere|AtmosphereShape> $atmosphere Atmospheric composition
     * @param UserParam|UserParamShape $creator A user
     * @param string $failureCallbackURL URL which gets invoked upon a failed operation
     * @param float $habitabilityIndex A score from 0 to 1 indicating potential habitability
     * @param PhysicalProperties|PhysicalPropertiesShape $physicalProperties
     * @param list<SatelliteParam|SatelliteParamShape> $satellites
     * @param string $successCallbackURL URL which gets invoked upon a successful operation
     * @param list<string> $tags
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
        RequestOptions|array|null $requestOptions = null,
    ): Planet;

    /**
     * @api
     *
     * @param int $planetID The ID of the planet to get
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        int $planetID,
        RequestOptions|array|null $requestOptions = null,
    ): Planet;

    /**
     * @api
     *
     * @param int $planetID The ID of the planet to get
     * @param \ScalarBw0gpDevPythonPypiTest\Planets\PlanetUpdateParams\Type|value-of<\ScalarBw0gpDevPythonPypiTest\Planets\PlanetUpdateParams\Type> $type
     * @param list<\ScalarBw0gpDevPythonPypiTest\Planets\PlanetUpdateParams\Atmosphere|AtmosphereShape1> $atmosphere Atmospheric composition
     * @param UserParam|UserParamShape $creator A user
     * @param string $failureCallbackURL URL which gets invoked upon a failed operation
     * @param float $habitabilityIndex A score from 0 to 1 indicating potential habitability
     * @param \ScalarBw0gpDevPythonPypiTest\Planets\PlanetUpdateParams\PhysicalProperties|PhysicalPropertiesShape1 $physicalProperties
     * @param list<SatelliteParam|SatelliteParamShape> $satellites
     * @param string $successCallbackURL URL which gets invoked upon a successful operation
     * @param list<string> $tags
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        int $planetID,
        string $name,
        \ScalarBw0gpDevPythonPypiTest\Planets\PlanetUpdateParams\Type|string $type,
        ?array $atmosphere = null,
        UserParam|array|null $creator = null,
        ?string $description = null,
        ?\DateTimeInterface $discoveredAt = null,
        ?string $failureCallbackURL = null,
        ?float $habitabilityIndex = null,
        ?string $image = null,
        \ScalarBw0gpDevPythonPypiTest\Planets\PlanetUpdateParams\PhysicalProperties|array|null $physicalProperties = null,
        ?array $satellites = null,
        ?string $successCallbackURL = null,
        ?array $tags = null,
        RequestOptions|array|null $requestOptions = null,
    ): Planet;

    /**
     * @api
     *
     * @param int $limit The number of items to return
     * @param int $offset The number of items to skip before starting to collect the result set
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        int $limit = 10,
        int $offset = 0,
        RequestOptions|array|null $requestOptions = null,
    ): PlanetListResponse;

    /**
     * @api
     *
     * @param int $planetID The ID of the planet to get
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        int $planetID,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;

    /**
     * @api
     *
     * @param int $planetID The ID of the planet to get
     * @param string|FileParam $image The image file to upload
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function uploadImage(
        int $planetID,
        string|FileParam|null $image = null,
        RequestOptions|array|null $requestOptions = null,
    ): PlanetUploadImageResponse;
}
