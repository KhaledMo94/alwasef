<?php

namespace App\Http\Requests;

use App\Models\PaymentAccount;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePaymentAccountRequest extends FormRequest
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
        if ($this->has('status')) {
            return;
        }

        $account = $this->route('payment_account');
        if ($account instanceof PaymentAccount) {
            $this->merge(['status' => $account->status]);

            return;
        }

        $this->merge(['status' => PaymentAccount::STATUS_ACTIVE]);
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
