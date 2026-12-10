<?php

declare(strict_types=1);

namespace ScalarBw0gpDevPythonPypiTest\Services;

use ScalarBw0gpDevPythonPypiTest\Client;
use ScalarBw0gpDevPythonPypiTest\ServiceContracts\WebhooksRawContract;

final class WebhooksRawService implements WebhooksRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {}
}
