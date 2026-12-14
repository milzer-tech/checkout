<?php

declare(strict_types=1);

namespace Nezasa\Checkout\Integrations\Nezasa\Dtos\Responses;

use Nezasa\Checkout\Dtos\BaseDto;

class ThemeSettingsResponse extends BaseDto
{
    /**
     * @param  string|null  $primaryColor  The brand colour of the IBE, as the IBE sends it.
     */
    public function __construct(
        public ?string $primaryColor = null,
    ) {}

    /**
     * @param  array<array-key, mixed>  $payload
     */
    public static function fromPayload(array $payload): self
    {
        $primaryColor = data_get($payload, 'theme.colors.primary');

        return new self(
            primaryColor: is_string($primaryColor) ? $primaryColor : null,
        );
    }
}
