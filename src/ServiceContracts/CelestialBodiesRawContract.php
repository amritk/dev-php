<?php

declare(strict_types=1);

namespace AmritkDevPhp\ServiceContracts;

use AmritkDevPhp\CelestialBodies\CelestialBodyCreateParams;
use AmritkDevPhp\Core\Contracts\BaseResponse;
use AmritkDevPhp\Core\Exceptions\APIException;
use AmritkDevPhp\Planets\Planet;
use AmritkDevPhp\Planets\Satellite;
use AmritkDevPhp\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \AmritkDevPhp\RequestOptions
 */
interface CelestialBodiesRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|CelestialBodyCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Planet|Satellite>
     *
     * @throws APIException
     */
    public function create(
        array|CelestialBodyCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
