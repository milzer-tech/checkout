<?php

declare(strict_types=1);

namespace Nezasa\Checkout\Integrations\Nezasa\Connectors;

use Milzer\HttpLogger\Core\LoggingOptions;
use Milzer\HttpLogger\Saloon\Contracts\ConfiguresLogging;
use Nezasa\Checkout\Integrations\Foundation\Traits\Connector\HasLogging;
use Saloon\Http\Connector;
use Saloon\Http\PendingRequest;
use Saloon\Traits\Makeable;
use Saloon\Traits\Plugins\HasTimeout;

/**
 * Connects to the public IBE of a TripBuilder, which needs no authentication.
 */
class NezasaIbeConnector extends Connector implements ConfiguresLogging
{
    use HasLogging;
    use HasTimeout;
    use Makeable;

    /**
     * The timeout in seconds for the connection, kept short as the page waits for it.
     */
    protected int $connectTimeout = 3;

    /**
     * The timeout in seconds for the request, kept short as the page waits for it.
     */
    protected int $requestTimeout = 5;

    public function __construct(private readonly string $ibeUrl) {}

    /**
     * Get the URL of the IBE of a TripBuilder, which has "-ibe" added to the subdomain of the TripBuilder,
     * e.g. https://gowayb2c-ibe.tripbuilder.app for https://gowayb2c.tripbuilder.app.
     * Returns null when the URL has no subdomain.
     */
    public static function urlOf(string $tripBuilderUrl): ?string
    {
        $parts = parse_url(trim($tripBuilderUrl));
        $host = is_array($parts) && isset($parts['host']) ? strtolower($parts['host']) : '';

        if (! str_contains($host, '.')) {
            return null;
        }

        [$subdomain, $domain] = explode('.', $host, 2);

        if (! str_ends_with($subdomain, '-ibe')) {
            $subdomain .= '-ibe';
        }

        $port = isset($parts['port']) ? ':'.$parts['port'] : '';

        return ($parts['scheme'] ?? 'https')."://{$subdomain}.{$domain}{$port}";
    }

    /**
     * Name the log entries of this connector so they are easy to find.
     */
    public function configureLogging(LoggingOptions $options, PendingRequest $pendingRequest): LoggingOptions
    {
        return $options->withOutgoingMessages(
            request: 'checkout-to-nezasa-ibe',
            response: 'nezasa-ibe-to-checkout',
            failure: 'nezasa-ibe-failed',
        );
    }

    /**
     * Define the base URL of the IBE.
     */
    public function resolveBaseUrl(): string
    {
        return $this->ibeUrl;
    }

    /**
     * Default Request Headers
     *
     * @return array<string, string>
     */
    protected function defaultHeaders(): array
    {
        return [
            'Accept' => 'application/json',
        ];
    }
}
