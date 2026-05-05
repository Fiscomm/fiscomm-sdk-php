<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\DTOs;

/**
 * Represents a single payment method entry.
 *
 * @see \Fiscomm\Sdk\Enums\PaymentType for supported type values.
 */
class PaymentDto
{
    public function __construct(
        /**
         * Payment type — accepts PascalCase (Cash, Card, WireTransfer, ...) or
         * lowercase (cash, card, wire_transfer, ...) variants.
         */
        public readonly string $type,
        public readonly float $amount,
    ) {}

    public function toArray(): array
    {
        return [
            'type'   => $this->type,
            'amount' => $this->amount,
        ];
    }
}
