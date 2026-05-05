<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\DTOs;

/**
 * Webhook configuration for async receipt creation.
 */
class WebhookConfigDto
{
    public function __construct(
        /** URL to POST the receipt result to */
        public readonly string $url,
        /** Additional headers to include in the webhook request */
        public readonly ?array $headers = null,
        /** Basic auth secret */
        public readonly ?string $apiKey = null,
    ) {}

    public function toArray(): array
    {
        return array_filter([
            'url'     => $this->url,
            'headers' => $this->headers,
            'apiKey'  => $this->apiKey,
        ], fn ($v) => $v !== null);
    }
}
