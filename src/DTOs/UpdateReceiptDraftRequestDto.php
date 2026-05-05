<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\DTOs;

/**
 * Payload for updating an existing receipt draft. All fields are optional.
 *
 * @see PUT /receipt/drafts/{id}
 */
class UpdateReceiptDraftRequestDto
{
    public function __construct(
        public readonly ?string $orderNumber                = null,
        public readonly ?string $buyerId                    = null,
        public readonly ?array  $items                      = null,
        public readonly ?array  $metaFields                 = null,
        public readonly ?string $draftName                  = null,
        public readonly ?array  $payments                   = null,
        public readonly ?string $invoiceType                = null,
        public readonly ?string $transactionType            = null,
        public readonly ?string $referentDocumentNumber     = null,
        public readonly ?string $referentDocumentDt         = null,
        public readonly ?string $buyerCostCenterId          = null,
        public readonly ?string $cashier                    = null,
        public readonly ?string $dateTimeOfIssue            = null,
        public readonly ?CreateReceiptSettingsDto $settings = null,
        public readonly ?int    $familyId                   = null,
    ) {}

    public function toArray(): array
    {
        $data = [];

        if ($this->orderNumber !== null)            $data['orderNumber']            = $this->orderNumber;
        if ($this->buyerId !== null)                $data['buyerId']                = $this->buyerId;
        if ($this->items !== null)                  $data['items']                  = array_map(fn (ItemDto $i) => $i->toArray(), $this->items);
        if ($this->metaFields !== null)             $data['metaFields']             = $this->metaFields;
        if ($this->draftName !== null)              $data['draftName']              = $this->draftName;
        if ($this->payments !== null)               $data['payments']               = array_map(fn (PaymentDto $p) => $p->toArray(), $this->payments);
        if ($this->invoiceType !== null)            $data['invoiceType']            = $this->invoiceType;
        if ($this->transactionType !== null)        $data['transactionType']        = $this->transactionType;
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
