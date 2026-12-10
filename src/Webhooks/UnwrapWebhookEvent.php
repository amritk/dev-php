<?php

declare(strict_types=1);

namespace ScalarBw0gpDevPythonPypiTest\Webhooks;

use ScalarBw0gpDevPythonPypiTest\Core\Concerns\SdkUnion;
use ScalarBw0gpDevPythonPypiTest\Core\Conversion\Contracts\Converter;
use ScalarBw0gpDevPythonPypiTest\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type NewPlanetWebhookEventShape from \ScalarBw0gpDevPythonPypiTest\Webhooks\NewPlanetWebhookEvent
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
