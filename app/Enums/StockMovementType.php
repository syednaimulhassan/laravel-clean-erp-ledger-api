<?php

declare(strict_types=1);

namespace App\Enums;

enum StockMovementType: string
{
    case PURCHASE = 'purchase';
    case SALE = 'sale';
    case TRANSFER_IN = 'transfer_in';
    case TRANSFER_OUT = 'transfer_out';
    case ADJUSTMENT = 'adjustment';

    public function isInbound(): bool
    {
        return match ($this) {
            self::PURCHASE, self::TRANSFER_IN => true,
            self::SALE, self::TRANSFER_OUT, self::ADJUSTMENT => false,
        };
    }

    public function isOutbound(): bool
    {
        return match ($this) {
            self::SALE, self::TRANSFER_OUT => true,
            self::PURCHASE, self::TRANSFER_IN, self::ADJUSTMENT => false,
        };
    }
}
