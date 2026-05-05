<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\Resources;

use Fiscomm\Sdk\DTOs\AdvanceFinalizeRequestDto;
use Fiscomm\Sdk\DTOs\CreateBulkReceiptRequestDto;
use Fiscomm\Sdk\DTOs\CreateReceiptAsyncRequestDto;
use Fiscomm\Sdk\DTOs\CreateReceiptDraftRequestDto;
use Fiscomm\Sdk\DTOs\CreateReceiptRequestDto;
use Fiscomm\Sdk\DTOs\RefundReceiptRequestDto;
use Fiscomm\Sdk\DTOs\SendReceiptEmailRequestDto;
use Fiscomm\Sdk\DTOs\UpdateReceiptDraftRequestDto;
use Fiscomm\Sdk\Enums\InvoiceType;
use Fiscomm\Sdk\Enums\TransactionType;
use GuzzleHttp\ClientInterface;

/**
 * Handles all /receipt/* endpoints.
 */
class ReceiptResource
{
    public function __construct(private readonly ClientInterface $client) {}

    // ─── Core receipt operations ───────────────────────────────────────────────

    /**
     * POST /receipt/{invoiceType}/{transactionType}
     * Create a fiscal receipt synchronously.
     */
    public function create(
        InvoiceType $invoiceType,
        TransactionType $transactionType,
        CreateReceiptRequestDto $dto,
    ): array {
        $response = $this->client->request(
            'POST',
            "/receipt/{$invoiceType->value}/{$transactionType->value}",
            ['json' => $dto->toArray()],
        );
        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * POST /receipt/{invoiceType}/{transactionType}/async
     * Create a fiscal receipt asynchronously.
     */
    public function createAsync(
        InvoiceType $invoiceType,
        TransactionType $transactionType,
        CreateReceiptAsyncRequestDto $dto,
    ): array {
        $response = $this->client->request(
            'POST',
            "/receipt/{$invoiceType->value}/{$transactionType->value}/async",
            ['json' => $dto->toArray()],
        );
        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * POST /receipt/{invoiceType}/{transactionType}/bulk
     * Create up to 30 fiscal receipts in a single request.
     */
    public function createBulk(
        InvoiceType $invoiceType,
        TransactionType $transactionType,
        CreateBulkReceiptRequestDto $dto,
    ): array {
        $response = $this->client->request(
            'POST',
            "/receipt/{$invoiceType->value}/{$transactionType->value}/bulk",
            ['json' => $dto->toArray()],
        );
        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * POST /receipt/advance/finalize
     * Finalize an advance receipt (creates ADVANCE/REFUND + NORMAL/SALE).
     */
    public function finalizeAdvance(AdvanceFinalizeRequestDto $dto): array
    {
        $response = $this->client->request('POST', '/receipt/advance/finalize', [
            'json' => $dto->toArray(),
        ]);
        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * POST /receipt/{invoiceNumber}/refund/full
     * Perform a full refund of a previously issued receipt identified by its invoice number.
     *
     * @param array<string, mixed>|RefundReceiptRequestDto $data
     */
    public function fullRefund(string $invoiceNumber, array|RefundReceiptRequestDto $data): array
    {
        $response = $this->client->request('POST', "/receipt/" . rawurlencode($invoiceNumber) . "/refund/full", [
            'json' => $data instanceof RefundReceiptRequestDto ? $data->toArray() : $data,
        ]);
        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * Alias for fullRefund() kept for backward compatibility.
     *
     * @param array<string, mixed>|RefundReceiptRequestDto $data
     */
    public function refund(string $invoiceNumber, array|RefundReceiptRequestDto $data): array
    {
        return $this->fullRefund($invoiceNumber, $data);
    }

    /**
     * POST /receipt/send-email
     * Send a previously issued receipt to an email address.
     */
    public function sendEmail(SendReceiptEmailRequestDto $dto): array
    {
        $response = $this->client->request('POST', '/receipt/send-email', [
            'json' => $dto->toArray(),
        ]);
        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * GET /receipt/tax-rates
     * Get VAT tax rates configured for a specific shop.
     */
    public function getTaxRates(int $shopId): array
    {
        $response = $this->client->request('GET', '/receipt/tax-rates', [
            'query' => ['shopId' => $shopId],
        ]);
        return json_decode($response->getBody()->getContents(), true);
    }

    // ─── Drafts ────────────────────────────────────────────────────────────────

    /**
     * POST /receipt/drafts
     * Create a receipt draft for later finalization.
     */
    public function createDraft(CreateReceiptDraftRequestDto $dto): array
    {
        $response = $this->client->request('POST', '/receipt/drafts', [
            'json' => $dto->toArray(),
        ]);
        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * GET /receipt/drafts
     * List receipt drafts with optional filters.
     *
     * @param array<string,mixed> $params
     */
    public function listDrafts(array $params = []): array
    {
        $response = $this->client->request('GET', '/receipt/drafts', [
            'query' => $params,
        ]);
        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * GET /receipt/drafts/{id}
     * Get a specific receipt draft by ID.
     */
    public function getDraft(int $id): array
    {
        $response = $this->client->request('GET', "/receipt/drafts/{$id}");
        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * PUT /receipt/drafts/{id}
     * Update an existing receipt draft.
     */
    public function updateDraft(int $id, UpdateReceiptDraftRequestDto $dto): array
    {
        $response = $this->client->request('PUT', "/receipt/drafts/{$id}", [
            'json' => $dto->toArray(),
        ]);
        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * DELETE /receipt/drafts/{id}
     * Permanently delete a receipt draft.
     */
    public function deleteDraft(int $id): array
    {
        $response = $this->client->request('DELETE', "/receipt/drafts/{$id}");
        return json_decode($response->getBody()->getContents(), true);
    }
}
