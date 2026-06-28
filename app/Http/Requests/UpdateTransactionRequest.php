<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTransactionRequest extends FormRequest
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
            'payment_account_id' => ['sometimes', 'required', 'integer', 'exists:payment_accounts,id'],
            'type' => ['sometimes', 'required', 'string', Rule::in(['deposit', 'withdraw'])],
            'amount' => ['sometimes', 'required', 'numeric', 'min:0.01', 'max:999999999.99'],
        ];
    }
}
