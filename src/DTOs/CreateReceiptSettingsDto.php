<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\DTOs;

/**
 * Optional settings to control receipt creation behaviour.
 */
class CreateReceiptSettingsDto
{
    public function __construct(
        public readonly ?bool $skipOrderNumberValidation   = null,
        public readonly ?bool $skipInvoiceNumberValidation = null,
        public readonly ?bool $skipAmountValidation        = null,
        /** If set, the receipt PDF will be emailed here immediately */
        public readonly ?string $sendToEmail               = null,
        public readonly ?bool $orderNumberUnderReceipt     = null,
    ) {}

    public function toArray(): array
    {
        return array_filter([
            'skipOrderNumberValidation'   => $this->skipOrderNumberValidation,
            'skipInvoiceNumberValidation' => $this->skipInvoiceNumberValidation,
            'skipAmountValidation'        => $this->skipAmountValidation,
            'sendToEmail'                 => $this->sendToEmail,
            'orderNumberUnderReceipt'     => $this->orderNumberUnderReceipt,
        ], fn ($v) => $v !== null);
    }
}
