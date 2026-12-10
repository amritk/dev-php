<?php

declare(strict_types=1);

namespace AmritkDevPhp\CelestialBodies;

use AmritkDevPhp\Core\Concerns\SdkUnion;
use AmritkDevPhp\Core\Conversion\Contracts\Converter;
use AmritkDevPhp\Core\Conversion\Contracts\ConverterSource;
use AmritkDevPhp\Planets\Planet;
use AmritkDevPhp\Planets\Satellite;

/**
 * A celestial body which can be either a planet or a satellite.
 *
 * @phpstan-import-type PlanetShape from \AmritkDevPhp\Planets\Planet
 * @phpstan-import-type SatelliteShape from \AmritkDevPhp\Planets\Satellite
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
