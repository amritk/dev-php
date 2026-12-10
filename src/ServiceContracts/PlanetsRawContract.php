<?php

declare(strict_types=1);

namespace AmritkDevPhp\ServiceContracts;

use AmritkDevPhp\Core\Contracts\BaseResponse;
use AmritkDevPhp\Core\Exceptions\APIException;
use AmritkDevPhp\Planets\Planet;
use AmritkDevPhp\Planets\PlanetCreateParams;
use AmritkDevPhp\Planets\PlanetListParams;
use AmritkDevPhp\Planets\PlanetListResponse;
use AmritkDevPhp\Planets\PlanetUpdateParams;
use AmritkDevPhp\Planets\PlanetUploadImageParams;
use AmritkDevPhp\Planets\PlanetUploadImageResponse;
use AmritkDevPhp\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \AmritkDevPhp\RequestOptions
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
