<?php

declare(strict_types=1);

namespace ScalarBw0gpDevPythonPypiTest\CelestialBodies;

use ScalarBw0gpDevPythonPypiTest\Core\Concerns\SdkUnion;
use ScalarBw0gpDevPythonPypiTest\Core\Conversion\Contracts\Converter;
use ScalarBw0gpDevPythonPypiTest\Core\Conversion\Contracts\ConverterSource;
use ScalarBw0gpDevPythonPypiTest\Planets\Planet;
use ScalarBw0gpDevPythonPypiTest\Planets\Satellite;

/**
 * A celestial body which can be either a planet or a satellite.
 *
 * @phpstan-import-type PlanetShape from \ScalarBw0gpDevPythonPypiTest\Planets\Planet
 * @phpstan-import-type SatelliteShape from \ScalarBw0gpDevPythonPypiTest\Planets\Satellite
 *
 * @phpstan-type CelestialBodyVariants = Planet|Satellite
 * @phpstan-type CelestialBodyShape = CelestialBodyVariants|PlanetShape|SatelliteShape
 */
final class CelestialBody implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'type';
    }

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return ['planet' => Planet::class, 'satellite' => Satellite::class];
    }
}
