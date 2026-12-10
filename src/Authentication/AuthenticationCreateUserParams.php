<?php

declare(strict_types=1);

namespace ScalarBw0gpDevPythonPypiTest\Authentication;

use ScalarBw0gpDevPythonPypiTest\Core\Attributes\Optional;
use ScalarBw0gpDevPythonPypiTest\Core\Attributes\Required;
use ScalarBw0gpDevPythonPypiTest\Core\Concerns\SdkModel;
use ScalarBw0gpDevPythonPypiTest\Core\Concerns\SdkParams;
use ScalarBw0gpDevPythonPypiTest\Core\Contracts\BaseModel;

/**
 * Time to create a user account, eh?
 *
 * @see ScalarBw0gpDevPythonPypiTest\Services\AuthenticationService::createUser()
 *
 * @phpstan-type AuthenticationCreateUserParamsShape = array{
 *   email: string, password: string, name?: string|null
 * }
 */
final class AuthenticationCreateUserParams implements BaseModel
{
    /** @use SdkModel<AuthenticationCreateUserParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $email;

    #[Required]
    public string $password;

    #[Optional]
    public ?string $name;

    /**
     * `new AuthenticationCreateUserParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AuthenticationCreateUserParams::with(email: ..., password: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AuthenticationCreateUserParams)->withEmail(...)->withPassword(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(
        string $email,
        string $password,
        ?string $name = null,
    ): self {
        $self = new self();

        $self['email'] = $email;
        $self['password'] = $password;

        null !== $name && ($self['name'] = $name);

        return $self;
    }

    public function withEmail(string $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }

    public function withPassword(string $password): self
    {
        $self = clone $this;
        $self['password'] = $password;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}
