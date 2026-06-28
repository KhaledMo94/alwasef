<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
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
            'payment_account_id' => ['required', 'integer', 'exists:payment_accounts,id'],
            'type' => ['required', 'string', Rule::in(['deposit', 'withdraw'])],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999999.99'],
        ];
    }
}
