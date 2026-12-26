<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Enums\StockMovementType;
use App\Exceptions\InsufficientStockException;
use App\Http\Requests\StoreStockMovementRequest;
use App\Http\Resources\StockMovementResource;
use App\Services\InventoryStockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

final class StockMovementController extends Controller
{
    public function __construct(
        private readonly InventoryStockService $stockService,
    ) {
    }

    public function store(StoreStockMovementRequest $request): JsonResponse
    {
        $validated = $request->validated();

        try {
            $movement = $this->stockService->record(
                storeId: (int) $validated['store_id'],
                productId: (int) $validated['product_id'],
                type: StockMovementType::from((string) $validated['type']),
                quantity: (float) $validated['quantity'],
                unitCostCents: (int) $validated['unit_cost_cents'],
                referenceNo: (string) $validated['reference_no'],
            );
        } catch (InsufficientStockException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
                'error_code' => 'INSUFFICIENT_STOCK',
            ], 422);
        }

        return (new StockMovementResource($movement))
            ->response()
            ->setStatusCode(201);
    }
}
