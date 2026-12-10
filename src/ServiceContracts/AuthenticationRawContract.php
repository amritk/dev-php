<?php

declare(strict_types=1);

namespace AmritkDevPhp\ServiceContracts;

use AmritkDevPhp\Authentication\AuthenticationCreateTokenParams;
use AmritkDevPhp\Authentication\AuthenticationCreateUserParams;
use AmritkDevPhp\Authentication\Token;
use AmritkDevPhp\Authentication\User;
use AmritkDevPhp\Core\Contracts\BaseResponse;
use AmritkDevPhp\Core\Exceptions\APIException;
use AmritkDevPhp\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \AmritkDevPhp\RequestOptions
 */
interface AuthenticationRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|AuthenticationCreateTokenParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Token>
     *
     * @throws APIException
     */
    public function createToken(
        array|AuthenticationCreateTokenParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|AuthenticationCreateUserParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<User>
     *
     * @throws APIException
     */
    public function createUser(
        array|AuthenticationCreateUserParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<User>
     *
     * @throws APIException
     */
    public function listMe(RequestOptions|array|null $requestOptions = null): BaseResponse;
}
