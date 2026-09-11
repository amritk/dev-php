<?php

declare(strict_types=1);

namespace ScalarBw0gpDevTypescriptTest\ServiceContracts;

use ScalarBw0gpDevTypescriptTest\CelestialBodies\CelestialBodyCreateParams;
use ScalarBw0gpDevTypescriptTest\Core\Contracts\BaseResponse;
use ScalarBw0gpDevTypescriptTest\Core\Exceptions\APIException;
use ScalarBw0gpDevTypescriptTest\Planets\Planet;
use ScalarBw0gpDevTypescriptTest\Planets\Satellite;
use ScalarBw0gpDevTypescriptTest\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarBw0gpDevTypescriptTest\RequestOptions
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
