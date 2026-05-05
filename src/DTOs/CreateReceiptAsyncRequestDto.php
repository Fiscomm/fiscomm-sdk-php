<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\DTOs;

/**
 * Payload for creating a fiscal receipt asynchronously.
 * The result will be POSTed to the provided webhook URL.
 *
 * @see POST /receipt/{invoiceType}/{transactionType}/async
 */
class CreateReceiptAsyncRequestDto
{
    /**
     * @param ItemDto[]    $items
     * @param PaymentDto[] $payments
     * @param array<string,mixed> $metaFields
     */
    public function __construct(
        public readonly string $orderNumber,
        public readonly string $buyerId,
        public readonly array $items,
        public readonly array $metaFields,
        public readonly array $payments,
        /** Required: webhook to receive the async processing result */
        public readonly WebhookConfigDto $webhook,
        public readonly ?string $referentDocumentNumber     = null,
        public readonly ?string $referentDocumentDt         = null,
        public readonly ?string $buyerCostCenterId          = null,
        public readonly ?string $cashier                    = null,
        public readonly ?string $dateTimeOfIssue            = null,
        public readonly ?CreateReceiptSettingsDto $settings = null,
        public readonly ?int $familyId                      = null,
    ) {}

    public function toArray(): array
    {
        $data = [
            'orderNumber' => $this->orderNumber,
            'buyerId'     => $this->buyerId,
            'items'       => array_map(fn (ItemDto $i) => $i->toArray(), $this->items),
            'metaFields'  => $this->metaFields,
            'payments'    => array_map(fn (PaymentDto $p) => $p->toArray(), $this->payments),
            'webhook'     => $this->webhook->toArray(),
        ];

        if ($this->referentDocumentNumber !== null) $data['referentDocumentNumber'] = $this->referentDocumentNumber;
        if ($this->referentDocumentDt !== null)     $data['referentDocumentDt']     = $this->referentDocumentDt;
        if ($this->buyerCostCenterId !== null)      $data['buyerCostCenterId']      = $this->buyerCostCenterId;
        if ($this->cashier !== null)                $data['cashier']                = $this->cashier;
        if ($this->dateTimeOfIssue !== null)        $data['dateTimeOfIssue']        = $this->dateTimeOfIssue;
        if ($this->settings !== null)               $data['settings']               = $this->settings->toArray();
        if ($this->familyId !== null)               $data['familyId']               = $this->familyId;

        return $data;
    }
}
