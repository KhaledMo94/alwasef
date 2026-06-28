<?php

namespace App\Http\Requests;

use App\Models\PaymentAccount;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePaymentAccountRequest extends FormRequest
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
            'status' => ['nullable', 'in:active,inactive'],
        ];

        foreach ($this->localeCodes() as $code) {
            $rules['name.'.$code] = ['required', 'string', 'max:255'];
            $rules['description.'.$code] = ['nullable', 'string', 'max:5000'];
        }

        return $rules;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'status' => $this->input('status', PaymentAccount::STATUS_ACTIVE),
        ]);
    }

    /**
     * @return list<string>
     */
    protected function localeCodes(): array
    {
        $codes = collect(config('app.dashboard_locales', []))
            ->pluck('code')
            ->filter()
            ->values()
            ->all();

        return $codes !== [] ? $codes : ['en', 'ar'];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $attributes = [
            'status' => __('Status'),
        ];

        foreach ($this->localeCodes() as $code) {
            $attributes['name.'.$code] = __('Name').' ('.$code.')';
            $attributes['description.'.$code] = __('Description').' ('.$code.')';
        }

        return $attributes;
    }
}
