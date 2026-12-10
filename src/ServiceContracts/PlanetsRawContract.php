<?php

declare(strict_types=1);

namespace ScalarBw0gpDevPythonPypiTest\ServiceContracts;

use ScalarBw0gpDevPythonPypiTest\Core\Contracts\BaseResponse;
use ScalarBw0gpDevPythonPypiTest\Core\Exceptions\APIException;
use ScalarBw0gpDevPythonPypiTest\Planets\Planet;
use ScalarBw0gpDevPythonPypiTest\Planets\PlanetCreateParams;
use ScalarBw0gpDevPythonPypiTest\Planets\PlanetListParams;
use ScalarBw0gpDevPythonPypiTest\Planets\PlanetListResponse;
use ScalarBw0gpDevPythonPypiTest\Planets\PlanetUpdateParams;
use ScalarBw0gpDevPythonPypiTest\Planets\PlanetUploadImageParams;
use ScalarBw0gpDevPythonPypiTest\Planets\PlanetUploadImageResponse;
use ScalarBw0gpDevPythonPypiTest\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarBw0gpDevPythonPypiTest\RequestOptions
 */
interface PlanetsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|PlanetCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Planet>
     *
     * @throws APIException
     */
    public function create(
        array|PlanetCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param int $planetID The ID of the planet to get
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Planet>
     *
     * @throws APIException
     */
    public function retrieve(
        int $planetID,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param int $planetID The ID of the planet to get
     * @param array<string,mixed>|PlanetUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Planet>
     *
     * @throws APIException
     */
    public function update(
        int $planetID,
        array|PlanetUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|PlanetListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PlanetListResponse>
     *
     * @throws APIException
     */
    public function list(
        array|PlanetListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param int $planetID The ID of the planet to get
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        int $planetID,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param int $planetID The ID of the planet to get
     * @param array<string,mixed>|PlanetUploadImageParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PlanetUploadImageResponse>
     *
     * @throws APIException
     */
    public function uploadImage(
        int $planetID,
        array|PlanetUploadImageParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
