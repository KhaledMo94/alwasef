<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreVariationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'array'],
            'description' => ['nullable', 'array'],
            'options' => ['required', 'array', 'min:1'],
            'options.*.name' => ['required', 'array'],
        ];

        foreach ($this->localeCodes() as $code) {
            $rules['name.'.$code] = ['required', 'string', 'max:255'];
            $rules['description.'.$code] = ['nullable', 'string', 'max:5000'];
            $rules['options.*.name.'.$code] = ['required', 'string', 'max:255'];
        }

        return $rules;
    }

    /**
     * @return list<string>
     */
    protected function localeCodes(): array
    {
        $codes = collect(config('app.application_locales', []))
            ->pluck('code')
            ->filter()
            ->values()
            ->all();

        return $codes !== [] ? $codes : ['en'];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $attributes = [];

        foreach ($this->localeCodes() as $code) {
            $attributes['name.'.$code] = __('Name').' ('.$code.')';
            $attributes['description.'.$code] = __('Description').' ('.$code.')';
            $attributes['options.*.name.'.$code] = __('Option name').' ('.$code.')';
        }

        return $attributes;
    }
}
