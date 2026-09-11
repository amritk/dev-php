<?php

declare(strict_types=1);

namespace ScalarBw0gpDevTypescriptTest\Webhooks;

use ScalarBw0gpDevTypescriptTest\Core\Concerns\SdkUnion;
use ScalarBw0gpDevTypescriptTest\Core\Conversion\Contracts\Converter;
use ScalarBw0gpDevTypescriptTest\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type NewPlanetWebhookEventShape from \ScalarBw0gpDevTypescriptTest\Webhooks\NewPlanetWebhookEvent
 *
 * @phpstan-type UnwrapWebhookEventVariants = NewPlanetWebhookEvent
 * @phpstan-type UnwrapWebhookEventShape = UnwrapWebhookEventVariants|NewPlanetWebhookEventShape
 */
final class UnwrapWebhookEvent implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [NewPlanetWebhookEvent::class];
    }
}
