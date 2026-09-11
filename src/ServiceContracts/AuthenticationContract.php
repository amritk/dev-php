<?php

declare(strict_types=1);

namespace ScalarBw0gpDevTypescriptTest\ServiceContracts;

use ScalarBw0gpDevTypescriptTest\Authentication\Token;
use ScalarBw0gpDevTypescriptTest\Authentication\User;
use ScalarBw0gpDevTypescriptTest\Core\Exceptions\APIException;
use ScalarBw0gpDevTypescriptTest\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarBw0gpDevTypescriptTest\RequestOptions
 */
interface AuthenticationContract
{
    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function createToken(
        string $email,
        string $password,
        RequestOptions|array|null $requestOptions = null,
    ): Token;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function createUser(
        string $email,
        string $password,
        ?string $name = null,
        RequestOptions|array|null $requestOptions = null,
    ): User;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listMe(RequestOptions|array|null $requestOptions = null): User;
}
