<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case BANK_TRANSFER = 'bank_transfer';
    case DIRECT_DEBIT = 'direct_debit';
    case CASH = 'cash';
    case CARD = 'card';
    case OTHER = 'other';
}
