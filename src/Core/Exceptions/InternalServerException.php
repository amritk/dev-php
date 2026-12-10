<?php

namespace AmritkDevPhp\Core\Exceptions;

class InternalServerException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'AmritkDevPhp Internal Server Exception';
}
