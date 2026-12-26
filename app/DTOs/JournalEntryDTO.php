<?php

declare(strict_types=1);

namespace App\DTOs;

use DateTimeImmutable;
use InvalidArgumentException;

final readonly class JournalEntryDTO
{
    /**
     * @param list<JournalLineDTO> $lines
     */
    public function __construct(
        public int $storeId,
        public string $referenceNo,
        public string $description,
        public DateTimeImmutable $postedAt,
        public array $lines,
        public ?int $createdBy = null,
    ) {
        if (count($this->lines) < 2) {
            throw new InvalidArgumentException('A double-entry journal must contain at least two lines.');
        }
    }

    public function totalDebitsCents(): int
    {
        return array_reduce(
            $this->lines,
            static fn (int $carry, JournalLineDTO $line): int => $carry + $line->debitCents,
            0
        );
    }

    public function totalCreditsCents(): int
    {
        return array_reduce(
            $this->lines,
            static fn (int $carry, JournalLineDTO $line): int => $carry + $line->creditCents,
            0
        );
    }

    public function isBalanced(): bool
    {
        return $this->totalDebitsCents() > 0
            && $this->totalDebitsCents() === $this->totalCreditsCents();
    }
}
