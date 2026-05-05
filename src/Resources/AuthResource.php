<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\Resources;

use GuzzleHttp\ClientInterface;

/**
 * Handles all /auth/* endpoints.
 */
class AuthResource
{
    public function __construct(private readonly ClientInterface $client) {}

    /**
     * POST /auth/verify-api-token
     * Verify the validity of the current API key.
     *
     * @return array{isValid: bool}
     */
    public function verifyToken(): array
    {
        $response = $this->client->request('POST', '/auth/verify-api-token');
        return json_decode($response->getBody()->getContents(), true);
    }
}
