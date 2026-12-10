<?php

declare(strict_types=1);

namespace AmritkDevPhp\Services;

use AmritkDevPhp\Client;
use AmritkDevPhp\ServiceContracts\WebhooksRawContract;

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
