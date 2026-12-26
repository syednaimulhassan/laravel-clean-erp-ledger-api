<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\LedgerRepositoryInterface;
use App\DTOs\JournalEntryDTO;
use App\Exceptions\UnbalancedLedgerException;

final class DoubleEntryLedgerService
{
    public function __construct(
        private readonly LedgerRepositoryInterface $repository,
    ) {
    }

    /**
     * Post a balanced double-entry journal entry into the multi-tenant ledger.
     *
     * @throws UnbalancedLedgerException
     */
    public function post(JournalEntryDTO $entry): int
    {
        if (! $entry->isBalanced()) {
            throw UnbalancedLedgerException::forTotals(
                $entry->totalDebitsCents(),
                $entry->totalCreditsCents(),
                $entry->referenceNo
            );
        }

        return $this->repository->persistJournalEntry($entry);
    }

    /**
     * Compute a store-scoped Trial Balance summary with balance verification.
     *
     * @return array{
     *     store_id: int,
     *     total_debit_cents: int,
     *     total_credit_cents: int,
     *     is_balanced: bool,
     *     accounts: list<array{account_id: int, account_code: string, account_name: string, debit_cents: int, credit_cents: int}>
     * }
     */
    public function trialBalance(int $storeId, ?string $fromDate = null, ?string $toDate = null): array
    {
        $rows = $this->repository->getTrialBalanceRows($storeId, $fromDate, $toDate);

        $totalDebits = 0;
        $totalCredits = 0;

        foreach ($rows as $row) {
            $totalDebits += $row['debit_cents'];
            $totalCredits += $row['credit_cents'];
        }

        return [
            'store_id' => $storeId,
            'total_debit_cents' => $totalDebits,
            'total_credit_cents' => $totalCredits,
            'is_balanced' => $totalDebits === $totalCredits,
            'accounts' => $rows,
        ];
    }
}
