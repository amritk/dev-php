<?php

declare(strict_types=1);

namespace ScalarBw0gpDevPythonPypiTest\ServiceContracts;

use ScalarBw0gpDevPythonPypiTest\Authentication\AuthenticationCreateTokenParams;
use ScalarBw0gpDevPythonPypiTest\Authentication\AuthenticationCreateUserParams;
use ScalarBw0gpDevPythonPypiTest\Authentication\Token;
use ScalarBw0gpDevPythonPypiTest\Authentication\User;
use ScalarBw0gpDevPythonPypiTest\Core\Contracts\BaseResponse;
use ScalarBw0gpDevPythonPypiTest\Core\Exceptions\APIException;
use ScalarBw0gpDevPythonPypiTest\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarBw0gpDevPythonPypiTest\RequestOptions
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
