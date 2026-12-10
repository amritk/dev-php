<?php

declare(strict_types=1);

namespace ScalarBw0gpDevPythonPypiTest\CelestialBodies\CelestialBodyCreateParams;

/**
 * One of `planet`, `terrestrial`, `gas_giant`, `ice_giant`, `dwarf`, `super_earth`, `satellite`, `moon`, `asteroid` or `comet`.
 */
enum Type: string
{
    case PLANET = 'planet';

    case TERRESTRIAL = 'terrestrial';

    case GAS_GIANT = 'gas_giant';

    case ICE_GIANT = 'ice_giant';

    case DWARF = 'dwarf';

    case SUPER_EARTH = 'super_earth';

    case SATELLITE = 'satellite';

    case MOON = 'moon';

    case ASTEROID = 'asteroid';

    case COMET = 'comet';
}
