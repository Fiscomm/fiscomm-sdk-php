<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\DTOs;

/**
 * A single receipt entry within a bulk create request.
 * Contains only per-receipt fiscal payload fields.
 */
class BulkReceiptItemDto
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

/**
 * Payload for bulk fiscal receipt creation (up to 30 receipts).
 *
 * @see POST /receipt/{invoiceType}/{transactionType}/bulk
 */
class CreateBulkReceiptRequestDto
{
    /**
     * @param BulkReceiptItemDto[] $receipts  Max 30 items
     */
    public function __construct(
        public readonly array $receipts,
    ) {}

    public function toArray(): array
    {
        return [
            'receipts'  => array_map(fn (BulkReceiptItemDto $r) => $r->toArray(), $this->receipts),
        ];
    }
}
