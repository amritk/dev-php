<?php

namespace ScalarBw0gpDevTypescriptTest\Core\Exceptions;

class RateLimitException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'ScalarBw0gpDevTypescriptTest Rate Limit Exception';
}
