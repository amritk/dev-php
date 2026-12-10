<?php

namespace AmritkDevPhp\Core\Exceptions;

class PermissionDeniedException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'AmritkDevPhp Permission Denied Exception';
}
