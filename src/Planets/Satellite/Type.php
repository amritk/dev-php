<?php

declare(strict_types=1);

namespace ScalarBw0gpDevTypescriptTest\Planets\Satellite;

enum Type: string
{
    case SATELLITE = 'satellite';

    case MOON = 'moon';

    case ASTEROID = 'asteroid';

    case COMET = 'comet';
}
