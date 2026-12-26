<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\StockMovementType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

final class StoreStockMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'store_id' => ['required', 'integer', 'min:1'],
            'product_id' => ['required', 'integer', 'min:1'],
            'type' => ['required', new Enum(StockMovementType::class)],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'unit_cost_cents' => ['required', 'integer', 'min:0'],
            'reference_no' => ['required', 'string', 'max:64'],
        ];
    }
}
