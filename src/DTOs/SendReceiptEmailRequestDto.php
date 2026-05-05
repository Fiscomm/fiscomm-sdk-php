<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\DTOs;

/**
 * Payload for sending a receipt via email.
 *
 * @see POST /receipt/send-email
 */
class SendReceiptEmailRequestDto
{
    /**
     * @param string[]      $cc
     * @param string[]      $bcc
     */
    public function __construct(
        public readonly string $invoiceNumber,
        public readonly string $email,
        public readonly array $cc        = [],
        public readonly array $bcc       = [],
    ) {}

    public function toArray(): array
    {
        $data = [
            'invoiceNumber' => $this->invoiceNumber,
            'email'         => $this->email,
        ];

        if (!empty($this->cc))       $data['cc']        = $this->cc;
        if (!empty($this->bcc))      $data['bcc']       = $this->bcc;

        return $data;
    }
}
