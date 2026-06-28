<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Hotel;
use App\Models\Product;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

class StoreStockAdjustmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $productIds = $this->input('item_product_id', []);
        $quantities = $this->input('item_quantity', []);

        $items = [];
        if (is_array($productIds) && is_array($quantities)) {
            foreach ($productIds as $i => $productId) {
                if ($productId === null || $productId === '') {
                    continue;
                }
                $items[] = [
                    'product_id' => $productId,
                    'quantity' => $quantities[$i] ?? null,
                ];
            }
        }

        $this->merge([
            'items' => $items,
        ]);
    }

    /**
     * @return array<string, array<int, mixed|string|Exists>>
     */
    public function rules(): array
    {
        return [
            'hotel_id' => [
                'required',
                'integer',
                Rule::exists('hotels', 'id')->where('status', Hotel::STATUS_ACTIVE),
            ],
            'reason' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')->where('status', Product::STATUS_ACTIVE),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'hotel_id' => __('Hotel'),
            'reason' => __('Reason'),
            'image' => __('Image'),
            'items' => __('Line items'),
            'items.*.product_id' => __('Product'),
            'items.*.quantity' => __('Quantity'),
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $items = $this->input('items', []);
            if (! is_array($items)) {
                return;
            }

            $ids = collect($items)->pluck('product_id')->filter(fn ($id) => $id !== null && $id !== '');
            if ($ids->count() !== $ids->unique()->count()) {
                $validator->errors()->add('items', __('Each product may only appear once.'));
            }
        });
    }

    protected function passedValidation(): void
    {
        $items = collect($this->input('items', []))->map(fn (array $row): array => [
            'product_id' => (int) $row['product_id'],
            'quantity' => (int) $row['quantity'],
        ])->values()->all();

        $this->merge(['items' => $items]);
    }
}
