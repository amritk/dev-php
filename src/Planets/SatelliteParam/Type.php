<?php

declare(strict_types=1);

namespace ScalarBw0gpDevPythonPypiTest\Planets\SatelliteParam;

enum Type: string
{
    case SATELLITE = 'satellite';

    case MOON = 'moon';

    case ASTEROID = 'asteroid';

    case COMET = 'comet';
}
