<?php

declare(strict_types=1);

namespace App\Exceptions;

use DomainException;

final class InsufficientStockException extends DomainException
{
    public static function forProduct(int $storeId, int $productId, float $available, float $requested): self
    {
        return new self(sprintf(
            'Insufficient stock for product #%d in store #%d: available %.3f, requested %.3f.',
            $productId,
            $storeId,
            $available,
            $requested
        ));
    }
}
