<?php

declare(strict_types=1);

namespace ScalarBw0gpDevTypescriptTest\Services;

use ScalarBw0gpDevTypescriptTest\Client;
use ScalarBw0gpDevTypescriptTest\ServiceContracts\WebhooksRawContract;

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
