<?php

namespace ScalarBw0gpDevPythonPypiTest\Core\Exceptions;

/**
 * Thrown from a middleware to have the current attempt retried, the way a connection error is:
 * after the usual backoff, while `maxRetries` allows, and only when the request body can be sent
 * again. When no retry is left the exception reaches the caller as it was thrown, its cause kept as
 * `getPrevious()`.
 */
class RetryableException extends ScalarBw0gpDevPythonPypiTestException
{
    /** @var string */
    protected const DESC = 'ScalarBw0gpDevPythonPypiTest Retryable Error';

    public function __construct(
        string $message = 'Retryable error.',
        ?\Throwable $previous = null,
    ) {
        parent::__construct(message: $message, previous: $previous);
    }
}
