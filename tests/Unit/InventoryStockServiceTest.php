<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Contracts\StockMovementRepositoryInterface;
use App\Enums\StockMovementType;
use App\Exceptions\InsufficientStockException;
use App\Services\InventoryStockService;
use PHPUnit\Framework\TestCase;

final class InventoryStockServiceTest extends TestCase
{
    public function test_it_calculates_weighted_average_cost_on_purchase(): void
    {
        $repository = new class implements StockMovementRepositoryInterface {
            public function lockCurrentStock(int $storeId, int $productId): array
            {
                return ['quantity' => 10.0, 'avg_cost_cents' => 10000];
            }

            public function recordMovement(
                int $storeId,
                int $productId,
                StockMovementType $type,
                float $quantity,
                int $unitCostCents,
                float $balanceAfter,
                int $avgCostAfterCents,
                string $referenceNo,
            ): array {
                return [
                    'id' => 1,
                    'store_id' => $storeId,
                    'product_id' => $productId,
                    'type' => $type->value,
                    'quantity' => $quantity,
                    'unit_cost_cents' => $unitCostCents,
                    'balance_after' => $balanceAfter,
                    'avg_cost_after_cents' => $avgCostAfterCents,
                    'reference_no' => $referenceNo,
                ];
            }
        };

        $service = new InventoryStockService($repository);

        // Existing: 10 @ 100.00 = 1000.00; New: 10 @ 140.00 = 1400.00 => 20 @ 120.00 (12000 cents)
        $result = $service->record(
            storeId: 1,
            productId: 42,
            type: StockMovementType::PURCHASE,
            quantity: 10.0,
            unitCostCents: 14000,
            referenceNo: 'PO-2026-001',
        );

        $this->assertSame(20.0, $result['balance_after']);
        $this->assertSame(12000, $result['avg_cost_after_cents']);
    }

    public function test_it_prevents_overselling_when_stock_is_insufficient(): void
    {
        $repository = new class implements StockMovementRepositoryInterface {
            public function lockCurrentStock(int $storeId, int $productId): array
            {
                return ['quantity' => 3.0, 'avg_cost_cents' => 10000];
            }

            public function recordMovement(
                int $storeId,
                int $productId,
                StockMovementType $type,
                float $quantity,
                int $unitCostCents,
                float $balanceAfter,
                int $avgCostAfterCents,
                string $referenceNo,
            ): array {
                return [];
            }
        };

        $service = new InventoryStockService($repository);

        $this->expectException(InsufficientStockException::class);

        $service->record(
            storeId: 1,
            productId: 42,
            type: StockMovementType::SALE,
            quantity: 5.0,
            unitCostCents: 10000,
            referenceNo: 'SO-2026-009',
        );
    }
}
