<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\Resources;

use GuzzleHttp\ClientInterface;

/**
 * Handles all /archive/* endpoints.
 */
class ArchiveResource
{
    public function __construct(private readonly ClientInterface $client) {}

    /**
     * GET /archive/receipts
     * List archived fiscal receipts with optional filters.
     *
     * @param array<string,mixed> $params
     */
    public function listReceipts(array $params = []): array
    {
        $response = $this->client->request('GET', '/archive/receipts', [
            'query' => $params,
        ]);
        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * GET /archive/receipts/{invoiceNumber}
     * Get full details of a single archived receipt by invoice number.
     */
    public function getReceipt(string $invoiceNumber, ?string $include = null): array
    {
        $query = $include !== null ? ['include' => $include] : [];
        $response = $this->client->request(
            'GET',
            '/archive/receipts/' . rawurlencode($invoiceNumber),
            ['query' => $query],
        );
        return json_decode($response->getBody()->getContents(), true);
    }

}
