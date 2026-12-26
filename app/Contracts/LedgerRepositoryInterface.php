<?php

declare(strict_types=1);

namespace App\Contracts;

use App\DTOs\JournalEntryDTO;

interface LedgerRepositoryInterface
{
    /**
     * Persist a validated, balanced journal entry atomically and return its created ID.
     */
    public function persistJournalEntry(JournalEntryDTO $entry): int;

    /**
     * Return trial balance rows for a given store_id and optional date range.
     *
     * @return list<array{account_id: int, account_code: string, account_name: string, debit_cents: int, credit_cents: int}>
     */
    public function getTrialBalanceRows(int $storeId, ?string $fromDate = null, ?string $toDate = null): array;
}
