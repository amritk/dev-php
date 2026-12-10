<?php

declare(strict_types=1);

namespace ScalarBw0gpDevPythonPypiTest\ServiceContracts;

use ScalarBw0gpDevPythonPypiTest\Core\Exceptions\WebhookException;
use ScalarBw0gpDevPythonPypiTest\Webhooks\NewPlanetWebhookEvent;

interface WebhooksContract
{
    /**
     * @api
     *
     * Unwraps a webhook event from its JSON representation.
     *
     * Verifies the Standard Webhooks signature first whenever a secret is available (`$secret`, or the client's), and then requires `$headers`; use `parseUnsafe()` for a payload already verified.
     *
     * @param array<string,string|list<string>>|null $headers
     *
     * @throws WebhookException
     */
    public function unwrap(
        string $body,
        ?array $headers = null,
        ?string $secret = null,
    ): NewPlanetWebhookEvent;

    /**
     * @api
     *
     * Verifies that the payload was signed with the webhook key, throwing when it was not.
     *
     * `$secret` defaults to the client's `$webhookSecret`.
     *
     * @param array<string,string|list<string>> $headers
     *
     * @throws WebhookException
     */
    public function verifySignature(
        string $body,
        array $headers,
        ?string $secret = null,
    ): void;

    /**
     * @api
     *
     * Parses the payload into a typed event without verifying its signature.
     *
     * Only use this for a payload whose signature was already verified, or in tests.
     *
     * @throws WebhookException
     */
    public function parseUnsafe(string $body): NewPlanetWebhookEvent;
}
