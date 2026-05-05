<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\Enums;

enum InvoiceType: string
{
    case Normal   = 'normal';
    case Training = 'training';
    case Advance  = 'advance';
    case Proforma = 'proforma';
    case Copy     = 'copy';
}
