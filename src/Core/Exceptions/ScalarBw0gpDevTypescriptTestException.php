<?php

namespace ScalarBw0gpDevTypescriptTest\Core\Exceptions;

class ScalarBw0gpDevTypescriptTestException extends \Exception
{
    /** @var string */
    protected const DESC = 'ScalarBw0gpDevTypescriptTest Error';

    public function __construct(
        string $message,
        int $code = 0,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($this::DESC . PHP_EOL . $message, $code, $previous);
    }
}
