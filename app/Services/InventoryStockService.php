<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\StockMovementRepositoryInterface;
use App\Enums\StockMovementType;
use App\Exceptions\InsufficientStockException;
use InvalidArgumentException;

final class InventoryStockService
{
    public function __construct(
        private readonly StockMovementRepositoryInterface $repository,
    ) {
    }

    /**
     * Record a concurrency-safe stock movement with Weighted Average Cost (WAC) valuation.
     *
     * @return array{
     *     id: int,
     *     store_id: int,
     *     product_id: int,
     *     type: string,
     *     quantity: float,
     *     unit_cost_cents: int,
     *     balance_after: float,
     *     avg_cost_after_cents: int,
     *     reference_no: string
     * }
     *
     * @throws InsufficientStockException
     */
    public function record(
        int $storeId,
        int $productId,
        StockMovementType $type,
        float $quantity,
        int $unitCostCents,
        string $referenceNo,
    ): array {
        if ($quantity <= 0.0) {
            throw new InvalidArgumentException('Stock movement quantity must be greater than zero.');
        }

        if ($unitCostCents < 0) {
            throw new InvalidArgumentException('Unit cost cannot be negative.');
        }

        $current = $this->repository->lockCurrentStock($storeId, $productId);
        $currentQty = $current['quantity'];
        $currentAvgCost = $current['avg_cost_cents'];

        if ($type->isOutbound()) {
            if ($currentQty < $quantity) {
                throw InsufficientStockException::forProduct($storeId, $productId, $currentQty, $quantity);
            }

            $newBalance = round($currentQty - $quantity, 3);
            $newAvgCost = $currentAvgCost;
        } elseif ($type->isInbound()) {
            $newBalance = round($currentQty + $quantity, 3);
            $existingValuation = $currentQty * $currentAvgCost;
            $incomingValuation = $quantity * $unitCostCents;
            $newAvgCost = $newBalance > 0.0
                ? (int) round(($existingValuation + $incomingValuation) / $newBalance)
                : $unitCostCents;
        } else {
            // Explicit stock adjustment keeps WAC intact and adjusts quantity directly
            $newBalance = round($currentQty + $quantity, 3);
            $newAvgCost = $currentAvgCost;
        }

        return $this->repository->recordMovement(
            storeId: $storeId,
            productId: $productId,
            type: $type,
            quantity: $quantity,
            unitCostCents: $unitCostCents,
            balanceAfter: $newBalance,
            avgCostAfterCents: $newAvgCost,
            referenceNo: $referenceNo,
        );
    }
}
