<?php

declare(strict_types=1);

namespace App\DTOs;

use InvalidArgumentException;

final readonly class JournalLineDTO
{
    public function __construct(
        public int $accountId,
        public int $debitCents = 0,
        public int $creditCents = 0,
        public ?string $memo = null,
    ) {
        if ($this->debitCents < 0 || $this->creditCents < 0) {
            throw new InvalidArgumentException('Debit and credit amounts must be non-negative.');
        }

        if ($this->debitCents === 0 && $this->creditCents === 0) {
            throw new InvalidArgumentException('A journal line must contain either a debit or credit amount.');
        }

        if ($this->debitCents > 0 && $this->creditCents > 0) {
            throw new InvalidArgumentException('A single journal line cannot carry both debit and credit values.');
        }
    }
}
