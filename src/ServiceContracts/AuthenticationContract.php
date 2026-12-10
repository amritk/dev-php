<?php

declare(strict_types=1);

namespace AmritkDevPhp\ServiceContracts;

use AmritkDevPhp\Authentication\Token;
use AmritkDevPhp\Authentication\User;
use AmritkDevPhp\Core\Exceptions\APIException;
use AmritkDevPhp\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \AmritkDevPhp\RequestOptions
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
