<?php

declare(strict_types=1);

namespace ScalarBw0gpDevTypescriptTest;

use Http\Discovery\Psr17FactoryDiscovery;
use Http\Discovery\Psr18ClientDiscovery;
use ScalarBw0gpDevTypescriptTest\Core\BaseClient;
use ScalarBw0gpDevTypescriptTest\Core\Implementation\StreamingHttpClient;
use ScalarBw0gpDevTypescriptTest\Core\Util;
use ScalarBw0gpDevTypescriptTest\Services\AuthenticationService;
use ScalarBw0gpDevTypescriptTest\Services\CelestialBodiesService;
use ScalarBw0gpDevTypescriptTest\Services\PlanetsService;
use ScalarBw0gpDevTypescriptTest\Services\WebhooksService;

/**
 * @phpstan-import-type NormalizedRequest from \ScalarBw0gpDevTypescriptTest\Core\BaseClient
 * @phpstan-import-type RequestOpts from \ScalarBw0gpDevTypescriptTest\RequestOptions
 */
class Client extends BaseClient
{
    public string $bearerAuth;

    public string $basicAuthUsername;

    public string $basicAuthPassword;

    public string $apiKeyHeader;

    public string $apiKeyQuery;

    public string $apiKeyCookie;

    public string $oAuth2;

    public string $openIDConnect;

    public string $webhookSecret;

    /**
     * @api
     */
    public PlanetsService $planets;

    /**
     * @api
     */
    public CelestialBodiesService $celestialBodies;

    /**
     * @api
     */
    public AuthenticationService $authentication;

    /**
     * @api
     */
    public WebhooksService $webhooks;

    /**
     * @param RequestOpts|null $requestOptions
     */
    public function __construct(
        ?string $bearerAuth = null,
        ?string $basicAuthUsername = null,
        ?string $basicAuthPassword = null,
        ?string $apiKeyHeader = null,
        ?string $apiKeyQuery = null,
        ?string $apiKeyCookie = null,
        ?string $oAuth2 = null,
        ?string $openIDConnect = null,
        ?string $webhookSecret = null,
        ?string $baseUrl = null,
        RequestOptions|array|null $requestOptions = null,
    ) {
        $this->bearerAuth = (string) (
            $bearerAuth ?? Util::getenv('BEARER_AUTH')
        );
        $this->basicAuthUsername = (string) (
            $basicAuthUsername ?? Util::getenv('BASIC_AUTH_USERNAME')
        );
        $this->basicAuthPassword = (string) (
            $basicAuthPassword ?? Util::getenv('BASIC_AUTH_PASSWORD')
        );
        $this->apiKeyHeader = (string) (
            $apiKeyHeader ?? Util::getenv('API_KEY_HEADER')
        );
        $this->apiKeyQuery = (string) (
            $apiKeyQuery ?? Util::getenv('API_KEY_QUERY')
        );
        $this->apiKeyCookie = (string) (
            $apiKeyCookie ?? Util::getenv('API_KEY_COOKIE')
        );
        $this->oAuth2 = (string) ($oAuth2 ?? Util::getenv('O_AUTH2'));
        $this->openIDConnect = (string) (
            $openIDConnect ?? Util::getenv('OPEN_ID_CONNECT')
        );
        $this->webhookSecret = (string) (
            $webhookSecret ?? Util::getenv('SCALAR_BW0_GP_WEBHOOK_SECRET')
        );

        $baseUrl ??= Util::getenv('SCALAR_BW0_GP_BASE_URL')
        ?: 'https://galaxy.scalar.com';

        $options = RequestOptions::parse(
            RequestOptions::with(
                uriFactory: Psr17FactoryDiscovery::findUriFactory(),
                streamFactory: Psr17FactoryDiscovery::findStreamFactory(),
                requestFactory: Psr17FactoryDiscovery::findRequestFactory(),
                transporter: Psr18ClientDiscovery::find(),
            ),
            $requestOptions,
        );

        if (is_null($options->streamingTransporter)) {
            assert(!is_null($options->transporter));
            $options->streamingTransporter =
                new StreamingHttpClient($options->transporter);
        }

        /** @var array<string, string|null> $headers */
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'User-Agent' => sprintf('ScalarGalaxy/PHP %s', VERSION),
            'X-Scalar-Lang' => 'php',
            'X-Scalar-Package-Version' => VERSION,
            'X-Scalar-Arch' => Util::machtype(),
            'X-Scalar-OS' => Util::ostype(),
            'X-Scalar-Runtime' => php_sapi_name(),
            'X-Scalar-Runtime-Version' => phpversion(),
        ];

        $customHeadersEnv = Util::getenv('SCALAR_BW0_GP_CUSTOM_HEADERS');
        if (null !== $customHeadersEnv) {
            foreach (explode("\n", $customHeadersEnv) as $line) {
                $colon = strpos($line, ':');
                if (false !== $colon) {
                    $headers[trim(substr($line, 0, $colon))] = trim(substr(
                        $line,
                        $colon + 1,
                    ));
                }
            }
        }

        parent::__construct(
            headers: $headers,
            baseUrl: $baseUrl,
            options: $options,
        );

        $this->planets = new PlanetsService($this);
        $this->celestialBodies = new CelestialBodiesService($this);
        $this->authentication = new AuthenticationService($this);
        $this->webhooks = new WebhooksService($this);
    }

    /** @return array<string,string> */
    protected function authHeaders(): array
    {
        return [
            ...$this->bearerAuthScheme(),
            ...$this->basicAuth(),
            ...$this->apiKeyHeaderScheme(),
            ...$this->oAuth2Scheme(),
            ...$this->openIDConnectScheme(),
        ];
    }

    /** @return array<string,string> */
    protected function authQuery(): array
    {
        return [...$this->apiKeyQueryScheme()];
    }

    /** @return array<string,string> */
    protected function authCookies(): array
    {
        return [...$this->apiKeyCookieScheme()];
    }

    /** @return array<string,string> */
    protected function bearerAuthScheme(): array
    {
        return (
            $this->bearerAuth
                ? ['Authorization' => "Bearer {$this->bearerAuth}"]
                : []
        );
    }

    /** @return array<string,string> */
    protected function basicAuth(): array
    {
        if (!$this->basicAuthUsername && !$this->basicAuthPassword) {
            return [];
        }

        $base64_credentials = base64_encode(
            "{$this->basicAuthUsername}:{$this->basicAuthPassword}",
        );

        return ['Authorization' => "Basic {$base64_credentials}"];
    }

    /** @return array<string,string> */
    protected function apiKeyHeaderScheme(): array
    {
        return $this->apiKeyHeader ? ['X-API-Key' => $this->apiKeyHeader] : [];
    }

    /** @return array<string,string> */
    protected function apiKeyQueryScheme(): array
    {
        return $this->apiKeyQuery ? ['api_key' => $this->apiKeyQuery] : [];
    }

    /** @return array<string,string> */
    protected function apiKeyCookieScheme(): array
    {
        return $this->apiKeyCookie ? ['api_key' => $this->apiKeyCookie] : [];
    }

    /** @return array<string,string> */
    protected function oAuth2Scheme(): array
    {
        return (
            $this->oAuth2 ? ['Authorization' => "Bearer {$this->oAuth2}"] : []
        );
    }

    /** @return array<string,string> */
    protected function openIDConnectScheme(): array
    {
        return (
            $this->openIDConnect
                ? ['Authorization' => "Bearer {$this->openIDConnect}"]
                : []
        );
    }

    /**
     * @param array<string,string|int|list<string|int>|null> $headers
     *
     * @return array<string,string|int|list<string|int>|null>
     */
    protected function withAuthCookies(array $headers): array
    {
        $cookies = self::cookiePairs($this->headers);
        foreach ($this->authCookies() as $name => $value) {
            $cookies[$name] = $value;
        }
        foreach (self::cookiePairs($headers) as $name => $value) {
            $cookies[$name] = $value;
        }
        foreach (array_keys($headers) as $name) {
            if (0 === strcasecmp($name, 'Cookie')) {
                unset($headers[$name]);
            }
        }

        if ([] === $cookies) {
            return $headers;
        }

        $pairs = [];
        foreach ($cookies as $name => $value) {
            $pairs[] = "{$name}={$value}";
        }
        $headers['Cookie'] = implode('; ', $pairs);

        return $headers;
    }

    /**
     * @param array<string,string|int|list<string|int>|null> $headers
     *
     * @return array<string,string>
     */
    protected static function cookiePairs(array $headers): array
    {
        $cookies = [];
        foreach ($headers as $name => $value) {
            if (0 !== strcasecmp($name, 'Cookie')) {
                continue;
            }

            foreach (is_array($value) ? $value : [$value] as $line) {
                foreach (explode(';', (string) $line) as $pair) {
                    $parts = explode('=', trim($pair), 2);
                    if ('' !== $parts[0]) {
                        $cookies[$parts[0]] = $parts[1] ?? '';
                    }
                }
            }
        }

        return $cookies;
    }

    /**
     * @internal
     *
     * @param string|list<string> $path
     * @param array<string,mixed> $query
     * @param array<string,string|int|list<string|int>|null> $headers
     * @param RequestOpts|null $opts
     *
     * @return array{NormalizedRequest, RequestOptions}
     */
    protected function buildRequest(
        string $method,
        string|array $path,
        array $query,
        array $headers,
        mixed $body,
        RequestOptions|array|null $opts,
    ): array {
        return parent::buildRequest(
            method: $method,
            path: $path,
            query: [...$this->authQuery(), ...$query],
            headers: $this->withAuthCookies([
                ...$this->authHeaders(),
                ...$headers,
            ]),
            body: $body,
            opts: $opts,
        );
    }
}
