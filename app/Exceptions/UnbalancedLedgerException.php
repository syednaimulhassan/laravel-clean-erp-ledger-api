<?php

declare(strict_types=1);

namespace App\Exceptions;

use DomainException;

final class UnbalancedLedgerException extends DomainException
{
    public static function forTotals(int $debitCents, int $creditCents, string $referenceNo): self
    {
        return new self(sprintf(
            'Journal entry [%s] is unbalanced: total debits (%d cents) !== total credits (%d cents).',
            $referenceNo,
            $debitCents,
            $creditCents
        ));
    }
}
