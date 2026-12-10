<?php

namespace AmritkDevPhp\Core\Exceptions;

class NotFoundException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'AmritkDevPhp Not Found Exception';
}
