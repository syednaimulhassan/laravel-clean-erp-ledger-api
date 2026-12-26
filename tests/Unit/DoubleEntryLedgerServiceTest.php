<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Contracts\LedgerRepositoryInterface;
use App\DTOs\JournalEntryDTO;
use App\DTOs\JournalLineDTO;
use App\Exceptions\UnbalancedLedgerException;
use App\Services\DoubleEntryLedgerService;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class DoubleEntryLedgerServiceTest extends TestCase
{
    public function test_it_posts_a_balanced_journal_entry(): void
    {
        $repository = new class implements LedgerRepositoryInterface {
            public ?JournalEntryDTO $saved = null;

            public function persistJournalEntry(JournalEntryDTO $entry): int
            {
                $this->saved = $entry;
                return 101;
            }

            public function getTrialBalanceRows(int $storeId, ?string $fromDate = null, ?string $toDate = null): array
            {
                return [];
            }
        };

        $service = new DoubleEntryLedgerService($repository);

        $entry = new JournalEntryDTO(
            storeId: 1,
            referenceNo: 'INV-2026-0001',
            description: 'POS Cash Sale',
            postedAt: new DateTimeImmutable('2026-12-26 12:00:00'),
            lines: [
                new JournalLineDTO(accountId: 1001, debitCents: 150000, memo: 'Cash Inflow'),
                new JournalLineDTO(accountId: 4001, creditCents: 150000, memo: 'Sales Revenue'),
            ],
        );

        $entryId = $service->post($entry);

        $this->assertSame(101, $entryId);
        $this->assertNotNull($repository->saved);
        $this->assertSame(150000, $repository->saved->totalDebitsCents());
    }

    public function test_it_rejects_unbalanced_journal_entries(): void
    {
        $repository = new class implements LedgerRepositoryInterface {
            public function persistJournalEntry(JournalEntryDTO $entry): int
            {
                return 0;
            }

            public function getTrialBalanceRows(int $storeId, ?string $fromDate = null, ?string $toDate = null): array
            {
                return [];
            }
        };

        $service = new DoubleEntryLedgerService($repository);

        $entry = new JournalEntryDTO(
            storeId: 1,
            referenceNo: 'INV-2026-ERR',
            description: 'Unbalanced Entry',
            postedAt: new DateTimeImmutable('2026-12-26 12:00:00'),
            lines: [
                new JournalLineDTO(accountId: 1001, debitCents: 150000),
                new JournalLineDTO(accountId: 4001, creditCents: 120000),
            ],
        );

        $this->expectException(UnbalancedLedgerException::class);
        $service->post($entry);
    }

    public function test_it_computes_balanced_trial_balance_summary(): void
    {
        $repository = new class implements LedgerRepositoryInterface {
            public function persistJournalEntry(JournalEntryDTO $entry): int
            {
                return 0;
            }

            public function getTrialBalanceRows(int $storeId, ?string $fromDate = null, ?string $toDate = null): array
            {
                return [
                    ['account_id' => 1001, 'account_code' => '1001', 'account_name' => 'Cash', 'debit_cents' => 250000, 'credit_cents' => 0],
                    ['account_id' => 4001, 'account_code' => '4001', 'account_name' => 'Sales', 'debit_cents' => 0, 'credit_cents' => 250000],
                ];
            }
        };

        $service = new DoubleEntryLedgerService($repository);
        $summary = $service->trialBalance(storeId: 1);

        $this->assertTrue($summary['is_balanced']);
        $this->assertSame(250000, $summary['total_debit_cents']);
        $this->assertSame(250000, $summary['total_credit_cents']);
    }
}
