<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHotelProductsRequest extends FormRequest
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
            'products' => ['nullable', 'array'],
            'products.*' => ['nullable', 'array'],
            'products.*.enabled' => ['nullable', 'boolean'],
            'products.*.price' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
        ];
    }
}
