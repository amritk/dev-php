<?php

declare(strict_types=1);

namespace AmritkDevPhp\Webhooks;

use AmritkDevPhp\Core\Concerns\SdkUnion;
use AmritkDevPhp\Core\Conversion\Contracts\Converter;
use AmritkDevPhp\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type NewPlanetWebhookEventShape from \AmritkDevPhp\Webhooks\NewPlanetWebhookEvent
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
