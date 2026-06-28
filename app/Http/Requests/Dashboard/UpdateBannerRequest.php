<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBannerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'array'],
            'name.*' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'array'],
            'description.*' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'status' => ['nullable', 'string', 'in:active,inactive'],
            'bannerable_type' => ['nullable', 'string', 'in:App\Models\Product,App\Models\Service'],
            'bannerable_id' => ['nullable', 'integer', 'required_with:bannerable_type'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name.*' => __('Title'),
            'description.*' => __('Description'),
            'image' => __('Image'),
            'status' => __('Status'),
            'bannerable_type' => __('Link Type'),
            'bannerable_id' => __('Linked Item'),
        ];
    }
}
