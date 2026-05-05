<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\Enums;

/**
 * Supported payment types.
 * Accepts both PascalCase (Cash, WireTransfer, ...) and lowercase variants (cash, wire_transfer, ...).
 */
enum PaymentType: string
{
    case Cash         = 'Cash';
    case Card         = 'Card';
    case WireTransfer = 'WireTransfer';
    case Check        = 'Check';
    case Voucher      = 'Voucher';
    case MobileMoney  = 'MobileMoney';
    case Virman       = 'Virman';
    case Mobile       = 'Mobile';
    case Factoring    = 'Factoring';
    case Account      = 'Account';
    case Other        = 'Other';
}
