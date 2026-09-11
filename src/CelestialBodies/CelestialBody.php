<?php

declare(strict_types=1);

namespace ScalarBw0gpDevTypescriptTest\CelestialBodies;

use ScalarBw0gpDevTypescriptTest\Core\Concerns\SdkUnion;
use ScalarBw0gpDevTypescriptTest\Core\Conversion\Contracts\Converter;
use ScalarBw0gpDevTypescriptTest\Core\Conversion\Contracts\ConverterSource;
use ScalarBw0gpDevTypescriptTest\Planets\Planet;
use ScalarBw0gpDevTypescriptTest\Planets\Satellite;

/**
 * A celestial body which can be either a planet or a satellite.
 *
 * @phpstan-import-type PlanetShape from \ScalarBw0gpDevTypescriptTest\Planets\Planet
 * @phpstan-import-type SatelliteShape from \ScalarBw0gpDevTypescriptTest\Planets\Satellite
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
