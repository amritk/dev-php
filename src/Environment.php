<?php

declare(strict_types=1);

namespace AmritkDevPhp;

/**
 * Named environments the client can be pointed at; see `Client::ENVIRONMENTS`.
 */
enum Environment: string
{
    case PRODUCTION = 'production';

    case RESPONDS_WITH_YOUR_REQUEST_DATA = 'responds_with_your_request_data';
}
