<?php

namespace ScalarBw0gpDevPythonPypiTest\Core\Exceptions;

class RateLimitException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'ScalarBw0gpDevPythonPypiTest Rate Limit Exception';
}
