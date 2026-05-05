<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\DTOs;

/**
 * Payload for POST /receipt/{invoiceNumber}/refund/full.
 */
class RefundReceiptRequestDto
{
    public function __construct(
        public readonly string $buyerId,
        public readonly ?string $orderNumber = null,
        public readonly ?string $toEmail = null,
        public readonly ?string $textHeader = null,
        public readonly ?string $textFooter = null,
        public readonly ?string $buyerCostCenterId = null,
        public readonly ?string $cashier = null,
        public readonly ?string $dateTimeOfIssue = null,
        public readonly ?CreateReceiptSettingsDto $settings = null,
        public readonly ?int $familyId = null,
    ) {}

    public function toArray(): array
    {
        $data = [
            'buyerId' => $this->buyerId,
        ];

        if ($this->orderNumber !== null) {
            $data['orderNumber'] = $this->orderNumber;
        }
        if ($this->toEmail !== null) {
            $data['toEmail'] = $this->toEmail;
        }
        if ($this->textHeader !== null) {
            $data['textHeader'] = $this->textHeader;
        }
        if ($this->textFooter !== null) {
            $data['textFooter'] = $this->textFooter;
        }
        if ($this->buyerCostCenterId !== null) {
            $data['buyerCostCenterId'] = $this->buyerCostCenterId;
        }
        if ($this->cashier !== null) {
            $data['cashier'] = $this->cashier;
        }
        if ($this->dateTimeOfIssue !== null) {
            $data['dateTimeOfIssue'] = $this->dateTimeOfIssue;
        }
        if ($this->settings !== null) {
            $data['settings'] = $this->settings->toArray();
        }
        if ($this->familyId !== null) {
            $data['familyId'] = $this->familyId;
        }

        return $data;
    }
}
