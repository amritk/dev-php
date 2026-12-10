<?php

namespace AmritkDevPhp\Core\Exceptions;

class RateLimitException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'AmritkDevPhp Rate Limit Exception';
}
