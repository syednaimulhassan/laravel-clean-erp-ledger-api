<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Enums\StockMovementType;

interface StockMovementRepositoryInterface
{
    /**
     * Lock and fetch the current stock snapshot for a product in a tenant store.
     *
     * @return array{quantity: float, avg_cost_cents: int}
     */
    public function lockCurrentStock(int $storeId, int $productId): array;

    /**
     * Persist a stock movement record and update the product's current stock balance.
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
     */
    public function recordMovement(
        int $storeId,
        int $productId,
        StockMovementType $type,
        float $quantity,
        int $unitCostCents,
        float $balanceAfter,
        int $avgCostAfterCents,
        string $referenceNo,
    ): array;
}
