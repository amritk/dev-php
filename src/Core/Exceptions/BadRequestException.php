<?php

namespace AmritkDevPhp\Core\Exceptions;

class BadRequestException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'AmritkDevPhp Bad Request Exception';
}
