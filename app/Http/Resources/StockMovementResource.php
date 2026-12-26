<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StockMovementResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource['id'],
            'store_id' => $this->resource['store_id'],
            'product_id' => $this->resource['product_id'],
            'type' => $this->resource['type'],
            'quantity' => $this->resource['quantity'],
            'unit_cost_cents' => $this->resource['unit_cost_cents'],
            'balance_after' => $this->resource['balance_after'],
            'avg_cost_after_cents' => $this->resource['avg_cost_after_cents'],
            'reference_no' => $this->resource['reference_no'],
        ];
    }
}
