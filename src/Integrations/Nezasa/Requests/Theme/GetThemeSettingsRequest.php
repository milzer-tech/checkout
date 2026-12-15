<?php

declare(strict_types=1);

namespace Nezasa\Checkout\Integrations\Nezasa\Requests\Theme;

use Nezasa\Checkout\Integrations\Nezasa\Dtos\Responses\ThemeSettingsResponse;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Get the theme of a TripBuilder IBE, such as its brand colours.
 */
class GetThemeSettingsRequest extends Request
{
    /**
     * Define the HTTP method.
     */
    protected Method $method = Method::GET;

    /**
     * Define the endpoint for the request.
     */
    public function resolveEndpoint(): string
    {
        return '/theming-service/v1/theme-settings';
    }

    /**
     * Cast the response to a DTO, which has no colour when the IBE did not answer with a theme.
     */
    public function createDtoFromResponse(Response $response): ThemeSettingsResponse
    {
        return ThemeSettingsResponse::fromPayload($response->ok() ? $response->array() : []);
    }
}
