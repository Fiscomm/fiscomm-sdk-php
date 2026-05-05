<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\Enums;

enum TransactionType: string
{
    case Sale     = 'sale';
    case Refund   = 'refund';
    case Finalize = 'finalize';
}
