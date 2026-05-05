<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\DTOs;

/**
 * Represents a single line item on a receipt.
 */
class ItemDto
{
    public function __construct(
        /** Product name */
        public readonly string $name,
        /** GTIN / barcode */
        public readonly string $gtin,
        public readonly float $quantity,
        public readonly float $unitPrice,
        public readonly float $totalAmount,
        /** Tax labels, e.g. ['A'], ['F'] */
        public readonly array $labels,
    ) {}

    public function toArray(): array
    {
        return [
            'name'        => $this->name,
            'gtin'        => $this->gtin,
            'quantity'    => $this->quantity,
            'unitPrice'   => $this->unitPrice,
            'totalAmount' => $this->totalAmount,
            'labels'      => $this->labels,
        ];
    }
}
