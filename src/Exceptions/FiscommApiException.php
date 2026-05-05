<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\Exceptions;

use RuntimeException;

/**
 * Thrown when the Fiscomm API returns a non-2xx response.
 */
class FiscommApiException extends RuntimeException
{
    public function __construct(
        private readonly int $statusCode,
        private readonly mixed $responseBody,
        string $message = '',
    ) {
        parent::__construct(
            $message !== '' ? $message : "Fiscomm API error: HTTP {$statusCode}",
            $statusCode,
        );
    }

    /** HTTP status code returned by the API (e.g. 401, 403, 404) */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /** Parsed JSON response body, or raw string if non-JSON */
    public function getResponseBody(): mixed
    {
        return $this->responseBody;
    }
}
